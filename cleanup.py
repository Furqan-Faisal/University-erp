import os
import re

def process_file(filepath):
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()
    
    original = content
    
    # Remove includes
    content = re.sub(r"@include\('dashboard\.partials\.navbar'\)\s*", "", content)
    content = re.sub(r"@include\('dashboard\.partials\.sidebar'\)\s*", "", content)
    
    # Check if the wrappers exist
    has_wrapper = '<div class="d-flex w-100">' in content
    if has_wrapper:
        content = content.replace('<div class="d-flex w-100">', '', 1)
        content = re.sub(r'<!-- Main Content -->\s*', '', content)
        content = re.sub(r'<div class="content-area[^>]*>\s*', '', content, count=1)
        
        # Now we need to remove exactly two closing </div> tags before @endsection
        idx = content.rfind('@endsection')
        if idx != -1:
            before_end = content[:idx]
            after_end = content[idx:]
            
            for _ in range(2):
                last_div = before_end.rfind('</div>')
                if last_div != -1:
                    before_end = before_end[:last_div] + before_end[last_div+6:]
            
            content = before_end + after_end

    if content != original:
        with open(filepath, 'w', encoding='utf-8') as f:
            f.write(content)
        print(f"Updated {filepath}")

views_dir = 'e:/Project_ERP/erp/resources/views'
for root, dirs, files in os.walk(views_dir):
    # skip layouts and partials
    if 'partials' in root or 'layouts' in root or 'auth' in root:
        continue
    for file in files:
        if file.endswith('.blade.php'):
            process_file(os.path.join(root, file))
