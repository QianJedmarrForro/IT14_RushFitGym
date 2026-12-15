"""Build the one-page Lab 2 sheet from its adjacent Markdown source."""
from pathlib import Path

from reportlab.lib.colors import HexColor, white
from reportlab.lib.pagesizes import letter
from reportlab.lib.utils import simpleSplit
from reportlab.pdfbase.pdfmetrics import stringWidth
from reportlab.pdfgen import canvas

root = Path(__file__).parent
source = (root / "mvp-scope-sheet.md").read_text(encoding="utf-8")
lines = source.splitlines()
out = root / "mvp-scope-sheet.pdf"
pdf = canvas.Canvas(str(out), pagesize=letter, invariant=True)
pdf.setTitle("RushFit Gym | Lab Exam 2 MVP scope sheet")
pdf.setAuthor("RushFit Gym project team")
ink, teal, grey = map(HexColor, ("#142E40", "#006A60", "#40596B"))
light, rule = map(HexColor, ("#EDF5F4", "#C9D8DB"))
height = letter[1]


def label(x, top, text, size=9.5, bold=False, color=ink, limit=None):
    font = "Helvetica-Bold" if bold else "Helvetica"
    if limit and stringWidth(text, font, size) > limit:
        raise ValueError(f"Text too wide for {limit} points: {text}")
    pdf.setFillColor(color)
    pdf.setFont(font, size)
    pdf.drawString(x, height - top, text)


def line(x1, y1, x2, y2, color=rule, width=0.6):
    pdf.setStrokeColor(color)
    pdf.setLineWidth(width)
    pdf.line(x1, height - y1, x2, height - y2)


def band(x, top, width, depth, color):
    pdf.setFillColor(color)
    pdf.rect(x, height - top - depth, width, depth, fill=1, stroke=0)


def field(key, title, x, top, width, value):
    pdf.acroForm.textfield(
        name=key, tooltip=title, value=value, x=x, y=height - top - 15,
        width=width, height=15, fontName="Helvetica", fontSize=9,
        fillColor=light, borderWidth=0, textColor=ink, maxlen=115,
    )


def section(number, top):
    title = next(s for s in lines if s.startswith(f"## {number}. ")).split(". ", 1)[1]
    label(34, top, f"0{number}", 10, True, teal)
    label(55, top, title, 12, True)


def value(name):
    return next(s for s in lines if s.startswith(f"**{name}** ")).split("** ")[1]


def paragraph(number, top):
    text = source.split(f"## {number}. ")[1].split("\n\n")[1]
    wrapped = simpleSplit(text, "Helvetica", 9.5, 544)
    if len(wrapped) > 2:
        raise ValueError(f"Section {number} exceeds its space")
    for i, row in enumerate(wrapped):
        label(34, top + i * 12, row)


band(34, 24, 544, 3, teal)
label(34, 44, "IT14/L    LAB EXAM 2", 9, True, teal)
label(494, 44, "11 DECEMBER 2026", 8.5, True, grey)
label(34, 68, "RushFit Gym", 22, True)
label(178, 68, "MVP scope sheet", 18, False, teal)
label(34, 87, "System", 9, True, grey)
label(86, 87, value("System"), 9.5)
label(399, 87, "Client", 9, True, grey)
label(439, 87, value("Client"), 9.5)
label(34, 105, "Team", 9, True, grey)
field("team", "Official team name", 84, 93, 250, value("Team"))
label(34, 122, "Members", 9, True, grey)
label(86, 122, value("Members"), 9.4, limit=492)

section(1, 147)
for i, row in enumerate(s for s in lines if s[:1].isdigit()):
    label(36, 165 + 14 * i, row[0], 9, True, teal)
    label(55, 165 + 14 * i, row[3:], 9.6, limit=522)

section(2, 232)
table = [s.strip("|").strip().split(" | ") for s in lines if s.startswith("| ") and "---" not in s]
for i, (feature, status, notes) in enumerate(table):
    top = 241 + 17 * i
    band(34, top, 544, 17, ink if not i else (white if i % 2 else light))
    label(40, top + 11.8, feature, 8.9, True, ink if i else white, 123)
    status_color = teal if status == "Done" else HexColor("#945000")
    label(169, top + 11.8, status, 8.9, True, status_color if i else white, 44)
    label(218, top + 11.8, notes, 9, not i, ink if i else white, 355)
line(34, 428, 578, 428)

section(3, 449)
paragraph(3, 465)
section(4, 488)
paragraph(4, 504)
field("proposal_changes", "Scope confirmation", 34, 523, 544,
      next(s for s in lines if s.startswith("Team and client confirmation")))

section(5, 561)
label(348, 561, "1 to N = one to many     PK = primary key     FK = foreign key", 8, False, grey)


def entity(x, top, width, name, *fields):
    band(x, top, width, 16, teal if name == "users" else ink)
    label(x + 5, top + 11, name, 8, True, white, width - 9)
    band(x, top + 16, width, 36, light)
    for i, row in enumerate(fields):
        label(x + 5, top + 27 + i * 10, row, 7.9, False, ink, width - 9)


def relation(left, right, top, dashed=False):
    pdf.saveState()
    if dashed:
        pdf.setDash(2, 2)
    line(left, top, right, top, grey, 0.9)
    pdf.restoreState()
    label(left + 2, top - 3, "1" if dashed else "N", 7, True, teal)
    label(right - 7, top - 3, "N" if dashed else "1", 7, True, teal)


entity(34, 573, 94, "membership_plans", "id PK, slug (unique)", "price, duration_days", "is_active")
entity(151, 573, 130, "membership_transactions", "id PK, user_id FK, status", "membership_plan, amount", "duration_days, processed_by FK")
entity(304, 573, 121, "users", "id PK, member_id, role", "approval_status, email", "membership_ends_at")
entity(448, 573, 130, "attendances", "id PK, user_id FK", "checked_in_at, checked_out_at", "checked_in_by, checked_out_by")
relation(128, 151, 600, dashed=True)
relation(281, 304, 600)
line(425, 600, 448, 600, grey, 0.9)
label(427, 597, "1", 7, True, teal)
label(441, 597, "N", 7, True, teal)

# The three lower tables each relate to a user in a different role.
line(369, 625, 369, 638, grey, 0.9)
label(373, 634, "1", 7, True, teal)
line(117, 638, 504, 638, grey, 0.9)
for x in (117, 309, 504):
    line(x, 638, x, 651, grey, 0.9)
    label(x + 4, 648, "N", 7, True, teal)
entity(34, 651, 166, "coach_assignment_requests", "id PK, member_id FK, coach_id FK", "responded_by FK, status")
entity(214, 651, 190, "coach_schedule_update_requests", "id PK, coach_id FK, status", "approved_by FK, declined_by FK")
entity(418, 651, 160, "notifications", "id PK, notifiable_type, notifiable_id", "read_at (polymorphic recipient)")
label(34, 718, "The dashed link matches a plan slug. Each purchase retains its original price and duration.", 8.7, False, grey)
label(34, 730, "Users can also act as coaches, approvers and attendance scanners.", 8.7, False, grey)
line(34, 744, 578, 744)
for x, title, url in (
    (34, "Lab 2 board", "https://github.com/users/QianJedmarrForro/projects/1/views/2"),
    (121, "Passing CI run", "https://github.com/QianJedmarrForro/IT14_RushFitGym/actions/runs/48765350192"),
):
    label(x, 759, title, 9, True, teal)
    width = stringWidth(title, "Helvetica-Bold", 9)
    line(x, 761, x + width, 761, teal)
    pdf.linkURL(url, (x, height - 763, x + width, height - 749), relative=0)
label(428, 759, "RUSHFIT GYM      /      LAB 2       1 of 1", 8, True, grey)
pdf.showPage()
pdf.save()
print(out)
