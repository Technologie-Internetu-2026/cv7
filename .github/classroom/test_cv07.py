import os
import re
import glob
import subprocess
import sys

score = 0
max_score = 100
messages = []

def add_result(points, passed, msg):
    global score
    if passed:
        score += points
        messages.append(f"[PASS] (+{points}b) {msg}")
    else:
        messages.append(f"[FAIL] (0/{points}b) {msg}")

def read_file(path):
    if not os.path.exists(path):
        return ""
    with open(path, "r", encoding="utf-8", errors="ignore") as f:
        return f.read()

# ---------------------------------------------------------
# 8.2: SQL súbory a štruktúra priečinkov
# ---------------------------------------------------------
has_schema = os.path.isfile("sql/schema.sql")
has_seed = os.path.isfile("sql/seed.sql")
add_result(10, has_schema and has_seed, "8.2: Existujú súbory sql/schema.sql a sql/seed.sql")

# ---------------------------------------------------------
# Kontrola PHP syntaxe všetkých súborov vo web/
# ---------------------------------------------------------
php_files = glob.glob("web/**/*.php", recursive=True)
syntax_ok = len(php_files) > 0
syntax_errors = []
for pf in php_files:
    res = subprocess.run(["php", "-l", pf], capture_output=True, text=True)
    if res.returncode != 0:
        syntax_ok = False
        syntax_errors.append(f"{pf}: {res.stderr.strip()}")

add_result(10, syntax_ok, f"PHP syntax všetkých súborov vo web/ je validná" + (f" ({'; '.join(syntax_errors)})" if syntax_errors else ""))

# ---------------------------------------------------------
# 8.3: Pripojenie k databáze (web/db.php)
# ---------------------------------------------------------
db_code = read_file("web/db.php")
has_pdo = "PDO" in db_code and "mysql:" in db_code
add_result(10, has_pdo, "8.3: web/db.php obsahuje PDO pripojenie k MySQL")

# ---------------------------------------------------------
# 8.4 & 8.5: Stránka Databáza (data.php) + kontrola duplicity + komentár
# ---------------------------------------------------------
data_files = ["web/data.php", "web/content/data.php"]
has_data_files = all(os.path.isfile(f) for f in data_files)
data_content = read_file("web/content/data.php")
has_prepare_fetch = "prepare(" in data_content and "execute(" in data_content and "fetch" in data_content
has_comment_85 = bool(re.search(r"(//|/\*|#).{15,}", data_content))

add_result(10, has_data_files and has_prepare_fetch, "8.4 & 8.5: Existuje data.php a používa PDO prepare/execute/fetch")
add_result(5, has_comment_85, "8.5: V content/data.php sa nachádza komentár s vysvetlením chyby pri duplicite")

# ---------------------------------------------------------
# 8.6: Stránka Nová ENTITA (web/add-*.php + web/content/add-*.php)
# ---------------------------------------------------------
add_web = glob.glob("web/add-*.php")
add_content_files = glob.glob("web/content/add-*.php")
has_add_files = len(add_web) > 0 and len(add_content_files) > 0
add_code = read_file(add_content_files[0]) if add_content_files else ""
has_insert = "INSERT" in add_code.upper() and "prepare(" in add_code
has_comment_86 = bool(re.search(r"(//|/\*|#).*([3]|tri|INSERT)", add_code, re.IGNORECASE))

add_result(10, has_add_files and has_insert, "8.6: Existuje add-<entita>.php s INSERT dotazom cez PDO")
add_result(5, has_comment_86, "8.6: Komentár na začiatku súboru odpovedá na počet INSERT príkazov")

# ---------------------------------------------------------
# 8.7: Stránka so zoznamom (JOIN + GET filter + bez statických dát)
# ---------------------------------------------------------
content_files = glob.glob("web/content/*.php")
list_file_found = False
for cf in content_files:
    txt = read_file(cf)
    if "JOIN" in txt.upper() and "$_GET" in txt and "method=\"get\"" in txt.lower().replace("'", '"'):
        list_file_found = True
        break

add_result(10, list_file_found, "8.7: Zoznam entít využíva SQL JOIN a filter cez formulár method=\"get\" ($_GET)")

# ---------------------------------------------------------
# 8.8: Detail záznamu (detail.php) + komentár so zlou verziou / SQL injection URL
# ---------------------------------------------------------
detail_exists = os.path.isfile("web/detail.php") and os.path.isfile("web/content/detail.php")
detail_code = read_file("web/content/detail.php")
detail_ok = detail_exists and "prepare(" in detail_code and "fetch" in detail_code
detail_comment_ok = bool(re.search(r"(//|/\*|#).*(OR|1=1|UNION|SELECT|')", detail_code, re.IGNORECASE))

add_result(10, detail_ok, "8.8: Existuje detail.php s bezpečným načítaním cez prepare() a fetch()")
add_result(5, detail_comment_ok, "8.8: Komentár v content/detail.php obsahuje zlú verziu / ukážku zraniteľnej URL")

# ---------------------------------------------------------
# 8.9: Stránka Prehľad (stats.php) - JOIN, GROUP BY, fetch
# ---------------------------------------------------------
stats_exists = os.path.isfile("web/stats.php") and os.path.isfile("web/content/stats.php")
stats_code = read_file("web/content/stats.php")
stats_ok = (
    stats_exists
    and "JOIN" in stats_code.upper()
    and "GROUP BY" in stats_code.upper()
    and "fetch" in stats_code
)
add_result(10, stats_ok, "8.9: Existuje stats.php obsahujúci JOIN, GROUP BY a výber záznamu cez fetch()")

# ---------------------------------------------------------
# 8.10: Menu v template.php (odstránený registračný formulár z menu, súbor zachovaný)
# ---------------------------------------------------------
tpl_files = glob.glob("web/**/template.php", recursive=True)
tpl_code = read_file(tpl_files[0]) if tpl_files else ""
menu_ok = (
    "data.php" in tpl_code
    and "stats.php" in tpl_code
    and "register.php" not in tpl_code
)
add_result(5, menu_ok, "8.10: Menu v template.php obsahuje data.php, stats.php a neobsahuje odkaz na register.php")

# ---------------------------------------------------------
# 8.11: Git história (minimálne 4 commity)
# ---------------------------------------------------------
git_res = subprocess.run(["git", "rev-list", "--count", "HEAD"], capture_output=True, text=True)
commit_count = int(git_res.stdout.strip()) if git_res.returncode == 0 else 0
add_result(10, commit_count >= 4, f"8.11: Repozitár má aspoň 4 commity (nájdených: {commit_count})")

# ---------------------------------------------------------
# Výpis výsledkov
# ---------------------------------------------------------
print("\n".join(messages))
print(f"\nCelkové skóre: {score} / {max_score}")

if score < max_score:
    sys.exit(1)
sys.exit(0)