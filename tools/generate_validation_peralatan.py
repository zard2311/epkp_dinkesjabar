"""
Generate validation-instrumen-peralatan.blade.php from self-assessment-instrumen4.blade.php
Extracts all question arrays, offsets, headings, and rawat-inap flags from the source file.
"""
import re
import os

BASE = os.path.join(os.path.dirname(__file__), '..')
SRC = os.path.join(BASE, 'resources/views/admin/dinkes/main/perizinan/self-assessment-instrumen4.blade.php')
DST = os.path.join(BASE, 'resources/views/admin/dinkes/main/perizinan/partials/validation-instrumen-peralatan.blade.php')

with open(SRC, encoding='utf-8') as f:
    src = f.read()

# ─── 1. Extract all $questionsXX arrays ───────────────────────────────────────
# Pattern: $questionsXX = [ ... ];
array_pattern = re.compile(
    r'\$questions([A-Z]{1,2}(?:Umum|Aspak)?)\s*=\s*\[(.*?)\];',
    re.DOTALL
)
arrays = {}  # name -> [(no, text), ...]
for m in array_pattern.finditer(src):
    name = m.group(1)
    body = m.group(2)
    items = re.findall(r'(\d+)\s*=>\s*\'(.*?)\'', body, re.DOTALL)
    arrays[name] = [(int(n), t.replace("\r", "").replace("\n", " ").strip()) for n, t in items]

# ─── 2. Extract section headings + loop info from rendering section ────────────
# We parse the rendering area (after @php closing that defines arrays)
# Each block has: h5/h6 headings + @foreach($questionsXX ...) + offset + ri_locked flag

# We'll extract each section by parsing the foreach loops and nearby headings
# First, let's map variable name to its offset by scanning @php $index = $no + N
offset_pattern = re.compile(
    r'@foreach\(\$questions([A-Z]{1,2}(?:Umum|Aspak)?)\s+as\s+\$no\s*=>\s*\$text\)\s*'
    r'@php\s*(?://[^\n]*)?\s*(?:\$index\s*=\s*(?:(\d+)\s*\+\s*\(int\)\s*\$no|\$no\s*\+\s*(\d+)|(\d+)\s*\+\s*\$no))',
    re.DOTALL
)

offsets = {}
for m in offset_pattern.finditer(src):
    name = m.group(1)
    if m.group(2):    # N + (int)$no  => offset N (BSAspak pattern)
        offsets[name] = ('aspak', int(m.group(2)))
    elif m.group(3):  # $no + N
        offsets[name] = ('standard', int(m.group(3)))
    elif m.group(4):  # N + $no
        offsets[name] = ('standard', int(m.group(4)))

# Special case: questionsA uses $field = 'peralatan_q'.$no (no + 0)
if 'A' not in offsets:
    offsets['A'] = ('standard', 0)

# questionsBSUmum uses $no + 1454
# questionsBSAspak uses 1458 + (int)$no  (handled as aspak)

# ─── 3. Build section list by parsing the rendering section ───────────────────
# We parse the src to find h5/h6 + foreach blocks in order
section_render_pattern = re.compile(
    r'(?:<h([56])[^>]*>(.*?)</h\1>|@foreach\(\$questions([A-Z]{1,2}(?:Umum|Aspak)?)\s)',
    re.DOTALL
)

sections = []  # list of dicts
current_h5 = ''
current_h6 = ''

# Include the top-level headings that appear BEFORE the @php arrays block
rendering_start = src.find('<h5 class="section-title">I. Ruang Klaster')
if rendering_start == -1:
    rendering_start = src.find('<h5 class="section-title">A. Alat Tunggal</h5>')
if rendering_start == -1:
    rendering_start = src.find('@foreach($questionsA ')

render_area = src[rendering_start:]

for m in section_render_pattern.finditer(render_area):
    if m.group(1):  # h5 or h6
        level = int(m.group(1))
        text = re.sub(r'<[^>]+>', '', m.group(2)).strip()
        if level == 5:
            current_h5 = text
            current_h6 = ''
        else:
            current_h6 = text
    else:  # @foreach
        var = m.group(3)
        if var in arrays and var in offsets:
            sections.append({
                'var': var,
                'h5': current_h5,
                'h6': current_h6,
                'items': arrays[var],
                'offset_type': offsets[var][0],
                'offset': offsets[var][1],
            })
            current_h6 = ''  # reset h6 after use; h5 persists

# ─── 4. Check rawat-inap only indexes ─────────────────────────────────────────
RI_ONLY = {833, 836, 910, 911, 912, 913, 914, 915, 1192}

# ─── 5. Render puskesmas answer display helper ────────────────────────────────
def pusk_display_php(var, no, index):
    """Return PHP snippet using $pVal_{index} variable."""
    v = f'$pVal_{index}'
    if var == 'BSUmum':
        return f"({v} == 1) ? 'Ya' : 'Tidak'"
    elif var == 'BSAspak':
        if no == 2:
            return f"({v} == 1) ? '≥80%' : (({v} == 2) ? '60-79%' : (({v} == 3) ? '<60%' : '—'))"
        else:
            return f"({v} == 1) ? 'Ya' : 'Tidak'"
    else:
        return f"({v} == 1) ? 'Ada, Lengkap' : (({v} == 2) ? 'Ada, Tidak Lengkap' : (({v} == 3) ? 'Tidak Ada' : '—'))"

# ─── 6. Generate the output ───────────────────────────────────────────────────
out = []
out.append('@php')
out.append('    $isRawatInap = (bool)($identity->perizinan_rawat_inap ?? false);')
out.append('    $peralatanRiOnlyIndexes = [833, 836, 910, 911, 912, 913, 914, 915, 1192];')
out.append('    // Peralatan answers stored in PerizinanInstrument4Answer, loaded as answers_list collection')
out.append('    $puskesmasAnswers = collect($puskesmasData ? ($puskesmasData->answers_list ?? []) : []);')
out.append('@endphp')
out.append('')

prev_h5 = None
for sec in sections:
    var = sec['var']
    h5  = sec['h5']
    h6  = sec['h6']
    items  = sec['items']
    otype  = sec['offset_type']
    offset = sec['offset']

    # Section headings as table rows
    if h5 and h5 != prev_h5:
        prev_h5 = h5
        out.append(f'<tr><td colspan="4" class="bg-secondary text-dark font-weight-bold py-2 px-3">{h5}</td></tr>')
    if h6:
        out.append(f'<tr><td colspan="4" class="bg-light text-dark font-weight-bold py-2 px-4">{h6}</td></tr>')

    # Rows for each question
    for no, text in items:
        if otype == 'aspak':
            index = offset + no
        else:
            index = no + offset

        field = f'peralatan_q{index}'
        is_ri = index in RI_ONLY

        display_expr = pusk_display_php(var, no, index)

        if is_ri:
            # Rawat inap only row
            out.append(f'@if($isRawatInap)')
        out.append(f'@php')
        out.append(f'    $pVal_{index} = $puskesmasAnswers->get({index});')
        out.append(f'    $provVal_{index} = $currentVal["{field}"] ?? null;')
        out.append(f'    $dispAns_{index} = $pVal_{index} !== null ? ({display_expr}) : \'—\';')
        out.append(f'    $ansClass_{index} = $pVal_{index} == 1 ? \'answer-ya\' : ($pVal_{index} == 2 ? \'answer-warning\' : ($pVal_{index} == 3 ? \'answer-tidak\' : \'answer-na\'));')
        out.append(f'@endphp')
        out.append(f'<tr>')
        out.append(f'    <td class="text-center font-weight-bold">{no}</td>')
        safe_text = text.replace("'", "\\'").replace('&', '&amp;')
        ri_badge = ' <span class="text-danger">*</span>' if is_ri else ''
        out.append(f'    <td style="white-space:normal;">{safe_text}{ri_badge}</td>')
        out.append(f'    <td class="text-center"><div class="answer-box {{{{$ansClass_{index}}}}}">{{{{$dispAns_{index}}}}}</div></td>')
        out.append(f'    <td class="validation-col">')
        out.append(f'        <div class="d-flex justify-content-center">')
        out.append(f'            <div class="custom-control custom-radio mr-3">')
        out.append(f'                <input type="radio" id="{field}_1" name="{field}" value="1" class="custom-control-input" {{{{ ($provVal_{index} == "1" || $provVal_{index} == 1) ? \'checked\' : \'\' }}}}>') 
        out.append(f'                <label class="custom-control-label" for="{field}_1">Sesuai</label>')
        out.append(f'            </div>')
        out.append(f'            <div class="custom-control custom-radio">')
        out.append(f'                <input type="radio" id="{field}_0" name="{field}" value="0" class="custom-control-input" {{{{ ($provVal_{index} == "0" || $provVal_{index} === 0) ? \'checked\' : \'\' }}}}>') 
        out.append(f'                <label class="custom-control-label" for="{field}_0">Tidak Sesuai</label>')
        out.append(f'            </div>')
        out.append(f'        </div>')
        out.append(f'    </td>')
        out.append(f'</tr>')
        if is_ri:
            out.append('@endif')

content = '\n'.join(out)
with open(DST, 'w', encoding='utf-8', newline='\n') as f:
    f.write(content)

print(f"Generated {DST}")
print(f"Sections: {len(sections)}")
total_q = sum(len(s['items']) for s in sections)
print(f"Total questions: {total_q}")

# Print any vars not mapped
all_vars = set(arrays.keys())
mapped = set(s['var'] for s in sections)
unmapped_arrays = all_vars - mapped
if unmapped_arrays:
    print(f"WARNING: arrays not rendered: {unmapped_arrays}")
missing_offset = all_vars - set(offsets.keys())
if missing_offset:
    print(f"WARNING: arrays with no offset: {missing_offset}")
