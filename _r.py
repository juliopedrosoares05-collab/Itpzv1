from docx import Document
d = Document('docs/Guiao_de_Mensalidade_ITPZ_original.docx')
print('paragraphs=', len(d.paragraphs))
print('tables=', len(d.tables))
print('---PARAS---')
for i,p in enumerate(d.paragraphs[:120]):
    t=p.text.strip()
    if t:
        print(i, '|', t[:220])
print('---TABLES---')
for ti,table in enumerate(d.tables[:10]):
    print('TABLE',ti,'rows=',len(table.rows),'cols=',len(table.columns))
    for ri,row in enumerate(table.rows[:25]):
        cells = [c.text.strip().replace('\n',' ')[:60] for c in row.cells]
        # dedupe consecutive same (merged cells)
        dedup=[]
        for c in cells:
            if not dedup or c!=dedup[-1]: dedup.append(c)
        print(' r',ri,':',' || '.join(dedup)[:260])
