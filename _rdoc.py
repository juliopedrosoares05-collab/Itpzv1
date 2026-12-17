import zipfile, re, os

def extract_docx(path):
    texts = []
    with zipfile.ZipFile(path) as z:
        # main document
        for name in ['word/document.xml','word/header1.xml','word/header2.xml','word/footer1.xml','word/footer2.xml']:
            if name in z.namelist():
                xml = z.read(name).decode('utf-8', errors='ignore')
                # extract text from w:t tags
                parts = re.findall(r'<w:t[^>]*>(.*?)</w:t>', xml)
                texts.append(f'--- {name} ---')
                # preserve some breaks
                # also detect paragraphs
                # simple approach: join and also show paragraph breaks
                para = re.sub(r'</w:p>', '\n', xml)
                para = re.sub(r'<w:tab[^/]*/?>', '\t', para)
                para = re.sub(r'<[^>]+>', '', para)
                para = para.replace('&amp;','&').replace('&lt;','<').replace('&gt;','>').replace('&quot;','"').replace('&#39;',"'")
                # collapse excessive blanks
                lines = [l.rstrip() for l in para.split('\n')]
                texts.append('\n'.join(l for l in lines if l.strip()!=''))
    return '\n'.join(texts)

for fn in sorted(os.listdir('docs')):
    if fn.lower().endswith('.docx'):
        print('='*60)
        print(fn)
        print(extract_docx(os.path.join('docs',fn))[:12000])
        print()
