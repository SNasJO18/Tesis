import cloudscraper, time

scraper = cloudscraper.create_scraper()
headers = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36"}

found = []

for n in ["11","12","13","14","15","16","17","18",
           "21","22","23","24","25","26","27","28",
           "31","32","33","34","35","36","37","38",
           "41","42","43","44","45","46","47","48"]:
    for prefix in ["i", ""]:
        for suffix in ["b", "p", "l"]:
            name = f"{prefix}{n}{suffix}"
            url = f"https://sepa.es/periodontograma/img/piezas/periodontograma-{name}.png"
            try:
                r = scraper.get(url, headers=headers, timeout=8)
                if r.status_code == 200:
                    sz = len(r.content)
                    found.append((name, sz))
                    print(f"  {name:10s} -> {sz:>6} bytes")
            except Exception:
                pass
            time.sleep(0.2)

print(f"\nTotal found: {len(found)}")
