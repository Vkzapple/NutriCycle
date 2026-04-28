"""
NutriCycle AI — ANP + MOORA Engine
=============================================================
Sistem prioritas distribusi makanan berlebih ke penerima.

Kriteria:
C1 Jumlah Makanan (kg)   BENEFIT  — semakin banyak makanan, makin prioritas didistribusi
C2 Jarak ke Penerima (km) COST    — semakin dekat, makin efisien
C3 Urgensi Penerima       BENEFIT  — skor 1-5, kebutuhan mendesak penerima
C4 Waktu Kadaluarsa (jam) COST    — semakin sedikit waktu tersisa, makin mendesak
C5 Kapasitas Penerima     BENEFIT  — skor 1-5, kemampuan menerima & mendistribusikan

Catatan MOORA: C4 (waktu kadaluarsa) diperlakukan COST karena
nilai kecil = hampir kadaluarsa = prioritas lebih tinggi untuk segera disalurkan.
"""
import sys, json, math, argparse
import numpy as np

CRITERIA = [
    {"key": "jumlah_makanan",   "label": "Jumlah Makanan (kg)",    "type": "benefit"},
    {"key": "jarak",            "label": "Jarak ke Penerima (km)", "type": "cost"},
    {"key": "urgensi_penerima", "label": "Urgensi Penerima",       "type": "benefit"},
    {"key": "waktu_kadaluarsa", "label": "Waktu Kadaluarsa (jam)", "type": "cost"},
    {"key": "kapasitas",        "label": "Kapasitas Penerima",     "type": "benefit"},
]

DEFAULT_PCM = np.array([
    [1,       3,      1/2,     1/3,        2      ],  
    [1/3,     1,      1/3,     1/5,        1/2    ],  
    [2,       3,      1,       1/2,        3      ],  
    [3,       5,      2,       1,          3      ], 
    [1/2,     2,      1/3,     1/3,        1      ], 
], dtype=float)

RI_TABLE = {1:0.00, 2:0.00, 3:0.58, 4:0.90, 5:1.12,
            6:1.24, 7:1.32, 8:1.41, 9:1.45}

def kategori_distribusi(y_score, scores_all):
    """Klasifikasi prioritas distribusi berdasarkan posisi relatif y_score."""
    max_s = max(scores_all)
    min_s = min(scores_all)
    rng   = max_s - min_s if max_s != min_s else 1
    ratio = (y_score - min_s) / rng
    if ratio >= 0.66: return "Prioritas Utama"
    if ratio >= 0.33: return "Prioritas Menengah"
    return "Prioritas Rendah"

def run_anp(pcm=None):
    if pcm is None:
        pcm = DEFAULT_PCM
    n = pcm.shape[0]

    col_sums   = pcm.sum(axis=0)
    normalized = pcm / col_sums
    weights    = normalized.mean(axis=1)

    weighted_sum = pcm @ weights
    lambda_max   = float((weighted_sum / weights).mean())
    CI  = (lambda_max - n) / (n - 1)
    CR  = CI / RI_TABLE.get(n, 1.49)

    return {
        "weights": {CRITERIA[i]["key"]: round(float(weights[i]), 6) for i in range(n)},
        "lambda_max": round(lambda_max, 4),
        "CI":         round(CI, 6),
        "CR":         round(CR, 6),
        "CR_passed":  bool(CR < 0.10),
    }

def haversine(lat1, lng1, lat2, lng2):
    R = 6371
    p1, p2 = math.radians(lat1), math.radians(lat2)
    dp = math.radians(lat2 - lat1)
    dl = math.radians(lng2 - lng1)
    a = math.sin(dp/2)**2 + math.cos(p1)*math.cos(p2)*math.sin(dl/2)**2
    return round(R * 2 * math.atan2(math.sqrt(a), math.sqrt(1 - a)), 3)

def kategori_jarak(km):
    if km <= 2:  return "Sangat Dekat"
    if km <= 5:  return "Dekat"
    if km <= 15: return "Sedang"
    return "Jauh"

def run_moora(donations, recipients, weights, center_lat, center_lng):
    """
    Jalankan MOORA untuk setiap pasangan (donasi × penerima).
    Output: ranking pasangan distribusi terbaik.

    Setiap 'alternatif' MOORA adalah kombinasi:
    - satu donasi makanan (dari restoran)
    - satu penerima (panti / komunitas)
    """
    keys  = [c["key"] for c in CRITERIA]
    types = [c["type"] for c in CRITERIA]
    w_arr = np.array([weights[k] for k in keys])


    alternatives = []
    for don in donations:
        for rec in recipients:

            if (rec.get("latitude") and rec.get("longitude") and
                    don.get("latitude") and don.get("longitude")):
                jarak = haversine(don["latitude"], don["longitude"],
                                  rec["latitude"], rec["longitude"])
            elif don.get("latitude") and don.get("longitude"):
                jarak = haversine(don["latitude"], don["longitude"],
                                  center_lat, center_lng)
            else:
                jarak = 0.0

            alternatives.append({
                "donation_id":     don["id"],
                "donation_name":   don["name"],
                "recipient_id":    rec["id"],
                "recipient_name":  rec["name"],
                "jenis_penerima":  rec.get("jenis_penerima", ""),
                "lat_don":         don.get("latitude"),
                "lng_don":         don.get("longitude"),
                "lat_rec":         rec.get("latitude"),
                "lng_rec":         rec.get("longitude"),
                "jumlah_makanan":   float(don.get("jumlah_makanan", 0)),
                "jarak":            jarak,
                "urgensi_penerima": float(rec.get("urgensi_penerima", 3)),
                "waktu_kadaluarsa": float(don.get("waktu_kadaluarsa", 24)),
                "kapasitas":        float(rec.get("kapasitas", 3)),
            })

    if not alternatives:
        return []

    dm = np.array([[alt[k] for k in keys] for alt in alternatives], dtype=float)

    denom = np.sqrt((dm**2).sum(axis=0))
    denom[denom == 0] = 1
    nm = dm / denom

    wm = nm * w_arr

    y = np.zeros(len(alternatives))
    for j, t in enumerate(types):
        if t == "benefit":
            y += wm[:, j]
        else:
            y -= wm[:, j]

    scores_all = y.tolist()

    results = []
    for i, alt in enumerate(alternatives):
        results.append({
            "donation_id":     alt["donation_id"],
            "donation_name":   alt["donation_name"],
            "recipient_id":    alt["recipient_id"],
            "recipient_name":  alt["recipient_name"],
            "jenis_penerima":  alt["jenis_penerima"],
            "lat_don":         alt["lat_don"],
            "lng_don":         alt["lng_don"],
            "lat_rec":         alt["lat_rec"],
            "lng_rec":         alt["lng_rec"],
            "jumlah_makanan":  alt["jumlah_makanan"],
            "jarak_km":        round(alt["jarak"], 3),
            "kategori_jarak":  kategori_jarak(alt["jarak"]),
            "urgensi_penerima": alt["urgensi_penerima"],
            "waktu_kadaluarsa": alt["waktu_kadaluarsa"],
            "kapasitas":        alt["kapasitas"],
            "normalized": {keys[j]: round(float(nm[i][j]), 6) for j in range(len(keys))},
            "y_score": round(float(y[i]), 6),
            "rank":    None,
            "kategori_distribusi": None,
        })

    results.sort(key=lambda x: x["y_score"], reverse=True)
    for r, item in enumerate(results, 1):
        item["rank"] = r
        item["kategori_distribusi"] = kategori_distribusi(item["y_score"], scores_all)

    return results

def generate_ai_insights(donations, rankings):
    """
    Generate insight berbasis data untuk membantu keputusan distribusi.
    (Upgrade ke ML model bisa dilakukan di sini nantinya)
    """
    insights = []

    kritis = [d for d in donations if d.get("waktu_kadaluarsa", 99) <= 6]
    if kritis:
        names = ", ".join([d["name"] for d in kritis[:3]])
        insights.append({
            "type":    "warning",
            "title":   "Makanan Hampir Kadaluarsa",
            "message": f"{len(kritis)} donasi kritis (≤6 jam): {names}. Segera distribusikan.",
            "icon":    "clock"
        })

    if donations:
        top_vol = max(donations, key=lambda d: d.get("jumlah_makanan", 0))
        insights.append({
            "type":    "info",
            "title":   "Volume Terbesar",
            "message": f"{top_vol['name']} menyumbang {top_vol.get('jumlah_makanan', 0)} kg. Pastikan penerima berkapasitas cukup.",
            "icon":    "package"
        })

    if rankings:
        top = rankings[0]
        insights.append({
            "type":    "success",
            "title":   "Rekomendasi Distribusi Utama",
            "message": f"Pasangan terbaik: {top['donation_name']} → {top['recipient_name']} (y-score: {top['y_score']})",
            "icon":    "check-circle"
        })

    total_kg    = sum(d.get("jumlah_makanan", 0) for d in donations)
    saved_est   = round(total_kg * 0.85, 1) 
    co2_saved   = round(saved_est * 2.5, 1)  
    insights.append({
        "type":    "impact",
        "title":   "Estimasi Dampak Lingkungan",
        "message": f"Total {total_kg} kg makanan, estimasi {saved_est} kg tersalurkan, ~{co2_saved} kg CO₂ terhindar.",
        "icon":    "leaf"
    })

    return insights

def process(payload):
    center     = payload.get("center", {"lat": -6.2088, "lng": 106.8456})
    donations  = payload.get("donations", []) 
    recipients = payload.get("recipients", [])  
    pcm_data   = payload.get("pcm", None)
    pcm        = np.array(pcm_data) if pcm_data else None

    if not donations:
        return {"success": False, "error": "Tidak ada data donasi makanan."}
    if not recipients:
        return {"success": False, "error": "Tidak ada data penerima."}

    anp = run_anp(pcm)
    if not anp["CR_passed"]:
        return {
            "success": False,
            "error":   f"CR={anp['CR']:.4f} > 0.10, matriks perbandingan tidak konsisten. Silakan revisi PCM.",
            "anp":     anp,
        }

    rankings = run_moora(donations, recipients, anp["weights"], center["lat"], center["lng"])
    insights = generate_ai_insights(donations, rankings)

    return {
        "success":   True,
        "anp":       anp,
        "rankings":  rankings,
        "insights":  insights,
        "meta": {
            "total_rankings":  len(rankings),
            "total_donations": len(donations),
            "total_recipients": len(recipients),
            "center":          center,
            "criteria":        CRITERIA,
        },
    }

class NpEncoder(json.JSONEncoder):
    def default(self, o):
        if isinstance(o, np.integer):  return int(o)
        if isinstance(o, np.floating): return float(o)
        if isinstance(o, np.bool_):    return bool(o)
        if isinstance(o, np.ndarray):  return o.tolist()
        return super().default(o)

if __name__ == "__main__":
    parser = argparse.ArgumentParser(description="NutriCycle ANP+MOORA Engine")
    parser.add_argument("--file",   type=str, help="Path ke JSON payload")
    parser.add_argument("payload",  nargs="?", type=str, help="JSON payload inline")
    args = parser.parse_args()

    if args.file:
        with open(args.file, "r", encoding="utf-8") as f:
            payload = json.load(f)
    elif args.payload:
        payload = json.loads(args.payload)
    else:
        payload = {
            "center": {"lat": -6.2088, "lng": 106.8456, "name": "Jakarta Pusat"},
            "donations": [
                {"id":1,"name":"Restoran Padang Sederhana","latitude":-6.200,"longitude":106.816,
                 "jenis_makanan":"Nasi & Lauk","jumlah_makanan":25,"waktu_kadaluarsa":8},
                {"id":2,"name":"Bakery Sunrise","latitude":-6.201,"longitude":106.817,
                 "jenis_makanan":"Roti & Kue","jumlah_makanan":12,"waktu_kadaluarsa":4},
                {"id":3,"name":"Warung Makan Ibu Sri","latitude":-6.202,"longitude":106.818,
                 "jenis_makanan":"Nasi Campur","jumlah_makanan":8,"waktu_kadaluarsa":6},
            ],
            "recipients": [
                {"id":1,"name":"Panti Asuhan Al-Hikmah","latitude":-6.205,"longitude":106.820,
                 "jenis_penerima":"Panti Asuhan","urgensi_penerima":5,"kapasitas":4},
                {"id":2,"name":"Komunitas Lansia RW 05","latitude":-6.195,"longitude":106.812,
                 "jenis_penerima":"Komunitas","urgensi_penerima":4,"kapasitas":3},
                {"id":3,"name":"Rumah Singgah Harapan","latitude":-6.210,"longitude":106.822,
                 "jenis_penerima":"Rumah Singgah","urgensi_penerima":5,"kapasitas":5},
                {"id":4,"name":"Masjid Baiturrahman","latitude":-6.198,"longitude":106.815,
                 "jenis_penerima":"Masjid/Mushola","urgensi_penerima":3,"kapasitas":4},
            ],
        }

    print(json.dumps(process(payload), indent=2, ensure_ascii=False, cls=NpEncoder))