import zipfile, re, sys
docx = sys.argv[1]
with zipfile.ZipFile(docx) as z:
    with z.open('word/document.xml') as f:
        xml = f.read().decode('utf-8', errors='ignore')
# extract text from <w:t> tags
texts = re.findall(r'<w:t[^>]*>(.*?)</w:t>', xml, flags=re.DOTALL)
# also detect paragraph breaks
# simple approach: replace </w:p> with newline
xml2 = xml.replace('</w:p>', '\n').replace('</w:tr>', '\n')
texts2 = re.findall(r'<w:t[^>]*>(.*?)</w:t>', xml2, flags=re.DOTALL)
# better: rebuild by paragraphs
from xml.etree import ElementTree as ET
# namespaces
ns = {'w':'http://schemas.openxmlformats.org/wordprocessingml/2006/main'}
root = ET.fromstring(xml)
paras = []
for p in root.iter('{http://schemas.openxmlformats.org/wordprocessingml/2006/main}p'):
    parts = []
    for t in p.iter('{http://schemas.openxmlformats.org/wordprocessingml/2006/main}t'):
        if t.text:
            parts.append(t.text)
    line = ''.join(parts).strip()
    if line:
        paras.append(line)
# print with some structure
for line in paras:
    print(line)
