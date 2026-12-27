"""
Builds lang/ar.json, lang/en.json and lang/fa.json from the trilingual source
files in this folder, so the three languages always share exactly the same keys.

    python3 lang/source/build.py
"""
import json, pathlib, runpy

here = pathlib.Path(__file__).parent
merged = {}
for part in sorted(here.glob('part*.py')):
    for key, value in runpy.run_path(str(part))['T'].items():
        if key in merged:
            raise SystemExit(f'Duplicate key {key} in {part.name}')
        if len(value) != 3 or not all(isinstance(v, str) and v for v in value):
            raise SystemExit(f'Key {key} needs three non-empty strings (en, ar, fa)')
        merged[key] = value

for i, locale in enumerate(['en', 'ar', 'fa']):
    data = {k: v[i] for k, v in sorted(merged.items())}
    (here.parent / f'{locale}.json').write_text(json.dumps(data, ensure_ascii=False, indent=4) + '\n', encoding='utf-8')
print(f'{len(merged)} keys written for en, ar, fa')
