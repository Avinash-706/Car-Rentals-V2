
import re

file_path = r"d:\SEMESTER - VII\carrental\forms\used_car.php"

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Replace </div < with </div> <
content = re.sub(r'</div\s*<', '</div> <', content)

# Replace </div at end of line with </div>
content = re.sub(r'</div\s*(\r?\n)', r'</div>\1', content)

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)

print("Fixed HTML tags.")
