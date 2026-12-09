from pathlib import Path
from reportlab.pdfgen import canvas
from reportlab.lib.colors import HexColor, black, white
from reportlab.lib.utils import simpleSplit

out = Path(__file__).with_name('mvp-scope-sheet.pdf')
c = canvas.Canvas(str(out), pagesize=(612,792))
c.setTitle('RushFit Gym - Lab Exam 2 MVP Scope Sheet')
c.setAuthor('RushFit Gym team')
y=756

def text(s, size=9, bold=False, x=36, width=540):
 global y
 c.setFont('Helvetica-Bold' if bold else 'Helvetica',size)
 for line in simpleSplit(s,'Helvetica-Bold' if bold else 'Helvetica',size,width):
  c.drawString(x,y,line); y-=size+3

def heading(s):
 global y
 y-=5; text(s,11,True)

def field(name,label,x,y0,width,value=''):
 c.setFont('Helvetica',9);c.drawString(x,y0+18,label)
 c.acroForm.textfield(name=name,value=value,tooltip=label,x=x,y=y0,width=width,height=17,fontSize=9,borderWidth=.5,borderColor=HexColor('#8a9095'),fillColor=white,textColor=black,forceBorder=True)

text('RUSHFIT GYM | MVP SCOPE SHEET',16,True)
text('Lab Exam 2 - Plan, Code, Build and Test',10)
text('System: RushFit Gym Member and Attendance Portal    Client: RushFit Gym',9)
field('team','Team: RushFit Gym project team (working label; confirm official name)',36,686,540,'RushFit Gym project team (working label)')
y=670
text('Members: Fritz Andrei E. Besagas; Qian Jedmarr G. Forro;',9)
text('Jose Joenard L. Loja; Shawn Harry D. Yuson.',9)
y=643
heading('1. Main flow')
text('1. Staff imports CSV; the member receives a unique temporary password and changes it at login.')
text('2. Staff approves the application, then separately confirms the collected cash payment.')
text('3. Payment activates exact-day membership; member opens the locally generated QR pass.')
text('4. Staff scans camera/image QR or enters ID for check-in/out; member views attendance history.')
heading('2. Feature status')
rows=[('Main flow / roles / validation','Done','Staff, coach and member; imported-member flow.'),('Logic 1: membership expiry','Done','Price/day snapshot; exact duration; renewal extension.'),('Logic 2: approval workflow','Done','Separate cash approval; repeat decisions rejected.'),('Logic 3: QR attendance','Done','Camera/image/manual; expired check-in rejected.'),('CSV import','Done','12-row sample; bad-row reports; login credentials.'),('Docker app + MySQL','Done','Automatic migrations; persistent data and key.'),('Automated tests / CI','Partial','62 PHP + 2 JS pass; main CI pending merge.')]
c.setFillColor(HexColor('#e9edf0'));c.rect(36,y-17,540,19,fill=1,stroke=0);c.setFillColor(black)
for x,s in [(42,'Feature'),(223,'Status'),(302,'Notes')]:c.setFont('Helvetica-Bold',9);c.drawString(x,y-10,s)
y-=31
for a,b,d in rows:
 for x,s in [(42,a),(223,b),(302,d)]:c.setFont('Helvetica',8);c.drawString(x,y,s)
 c.setStrokeColor(HexColor('#dce0e3'));c.line(36,y-7,576,y-7);y-=20
heading('3. Left for the Final')
text('Rotating time-sensitive QR, email inquiries/SMS, report exports, deployment and monitoring.')
heading('4. Changes from proposal and reason')
text('Compared with the saved November 2026 proposal: MVP uses static member QR IDs plus live expiry')
text('checks. Rotating QR, email inquiries and richer reports are deferred to focus on the tested core flow.')
field('proposal_changes','Team confirmation / additional proposal changes',36,y-25,540,'Scope changes documented; team/client confirmation pending.')
y-=46
heading('5. Updated domain ERD')
# Compact table relationship diagram, with fields and explicit cardinality.
base=y-82
boxes=[(36,base+36,155,43,'membership_plans','id PK | slug UK | price | days'),(228,base+36,156,43,'users','id PK | role | status | expiry'),(421,base+36,155,43,'attendances','user_id FK | in/out | scanner'),(36,base-38,173,49,'membership_transactions','user_id FK | plan slug | amount','duration_days | status | processed_by'),(228,base-38,168,49,'coach_assignment_requests','member_id FK | coach_id FK','status | requested/responded'),(421,base-38,155,49,'coach_schedule_requests*','coach_id FK | proposed hours','status | reviewer')]
for x,b,w,h,title,*lines in boxes:
 c.setStrokeColor(HexColor('#87929c'));c.roundRect(x,b,w,h,4,stroke=1,fill=0)
 c.setFont('Helvetica-Bold',8);c.drawString(x+5,b+h-12,title)
 c.setFont('Helvetica',7)
 for i,line in enumerate(lines):c.drawString(x+5,b+h-24-i*10,line)
c.setStrokeColor(black)
for x1,y1,x2,y2,label in [(384,base+57,421,base+57,'1 : N'),(111,base+36,111,base+11,'1:N'),(306,base+36,306,base+11,'1:N'),(360,base+36,360,base+20,'1:N')]:
 c.line(x1,y1,x2,y2);c.setFont('Helvetica',6);c.drawString((x1+x2)/2+2,(y1+y2)/2+3,label)
c.line(360,base+20,498,base+20);c.line(498,base+20,498,base+11)
c.line(244,base+36,244,base+20);c.line(244,base+20,196,base+20);c.line(196,base+20,196,base+11)
y=base-53
text('users 1:N membership_transactions; users 1:N notifications (polymorphic).',7)
text('Users self-reference coach/approver. Plan slug is logical; transaction price/days are snapshots.',7)
text('* Full table name: coach_schedule_update_requests. Infrastructure tables omitted.',7)
c.setFont('Helvetica',7);c.drawString(36,25,'Roster from November 2026 proposal. Confirm team label/changes and verify main CI before submitting.  |  Detailed rules and tests: README.md')
c.showPage();c.save()
print(out)
