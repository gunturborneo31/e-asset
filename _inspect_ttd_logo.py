from openpyxl import load_workbook
from pathlib import Path

path = Path('docs') / 'pakta integritas - ttd.xlsx'
wb = load_workbook(path)
ws = wb.active
print('sheet', ws.title)
print('images', len(getattr(ws, '_images', [])))
for i, img in enumerate(getattr(ws, '_images', []), 1):
    anc = getattr(img, 'anchor', None)
    print('img', i, 'anchor', anc)
print('merged ranges', len(ws.merged_cells.ranges))
for r in ws.merged_cells.ranges:
    if str(r).startswith('A1') or str(r).startswith('A2') or str(r).startswith('B1') or str(r).startswith('B2'):
        print('header merge', r)
print('A1', ws['A1'].value)
print('A2', ws['A2'].value)
