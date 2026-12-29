<?php
/**
 * Filterable college cards for ipu-colleges-list.php.
 * Area and courses come from include/data/college-official-2026.php, so the cards
 * always match the college pages. Colleges missing from that file are listed in $cl_extra.
 * A college without a genuine photo gets a blue panel with its short name.
 */
$cl_data = (require __DIR__ . '/../data/college-official-2026.php')['colleges'];

// key => [card heading, full name]
$cl_names = [
    'usict' => ['USICT', 'University School of Information, Communication & Technology'],
    'usar' => ['USAR', 'University School of Automation & Robotics'],
    'mait' => ['MAIT', 'Maharaja Agrasen Institute of Technology'],
    'msit' => ['MSIT', 'Maharaja Surajmal Institute of Technology'],
    'bpit' => ['BPIT', 'Bhagwan Parshuram Institute of Technology'],
    'bvcoe' => ['BVP / BVCOE', 'Bharati Vidyapeeth\'s College of Engineering'],
    'vips' => ['VIPS-TC', 'Vivekananda Institute of Professional Studies'],
    'adgips' => ['ADGIPS (ADGITM)', 'Dr. Akhilesh Das Gupta Institute of Professional Studies'],
    'gtbit' => ['GTBIT', 'Guru Tegh Bahadur Institute of Technology'],
    'hmr' => ['HMR', 'HMR Institute of Technology and Management'],
    'dtc' => ['DTC', 'Delhi Technical Campus'],
    'jemtec' => ['JEMTEC', 'JIMS Engineering Management Technical Campus'],
    'echelon' => ['Echelon', 'Echelon Institute of Technology'],
    'fairfield' => ['Fairfield', 'Fairfield Institute of Management & Technology'],
    'gnit' => ['GNIT', 'Greater Noida Institute of Technology'],
    'gtb4cec' => ['GTB4CEC', 'Guru Tegh Bahadur 4th Centenary Engineering College'],
    'sbit' => ['SBIT', 'Shri Balwant Institute of Technology'],
    'tiips' => ['TIIPS', 'Trinity Institute of Innovations in Professional Studies'],
    'tribhuvan' => ['Tribhuvan', 'Tribhuvan College'],
    'uslls' => ['USLS', 'University School of Law & Legal Studies'],
    'maims' => ['MAIMS', 'Maharaja Agrasen Institute of Management Studies'],
    'tips' => ['TIPS', 'Trinity Institute of Professional Studies'],
    'gibs' => ['GIBS', 'Gitarattan International Business School'],
    'dme' => ['DME', 'Delhi Metropolitan Education'],
    'usms' => ['USMS', 'University School of Management Studies'],
    'msi' => ['MSI', 'Maharaja Surajmal Institute'],
    'dias' => ['DIAS', 'Delhi Institute of Advanced Studies'],
    'jims' => ['JIMS Rohini', 'Jagan Institute of Management Studies'],
    'mabs' => ['MABS', 'Maharaja Agrasen Business School'],
    'rdias' => ['RDIAS', 'Rukmini Devi Institute of Advanced Studies'],
    'cpj' => ['CPJ', 'CPJ College of Higher Studies & School of Law'],
    'ndim' => ['NDIM', 'New Delhi Institute of Management'],
    'kcc' => ['KCC', 'KCC Institute of Legal & Higher Education'],
    'ideal' => ['Ideal', 'Ideal Institute of Management & Technology'],
    'bcips' => ['BCIPS', 'Banarsidas Chandiwala Institute of Professional Studies'],
    'sgtbimit' => ['SGTBIMIT', 'Sri Guru Tegh Bahadur Institute of Management & IT'],
    'sirifort' => ['Sirifort', 'Sirifort Institute of Management Studies'],
    'tecnia' => ['Tecnia', 'Tecnia Institute of Advanced Studies'],
    'dspsr' => ['DSPSR', 'Delhi School of Professional Studies and Research'],
    'usmc' => ['USMC', 'University School of Mass Communication'],
    'jims-vk' => ['JIMS Vasant Kunj', 'Jagannath International Management School'],
    'jims-kalkaji' => ['JIMS Kalkaji', 'Jagannath International Management School'],
    'bvicam' => ['BVICAM', 'Bharati Vidyapeeth Institute of Computer Applications & Management'],
    'ushss' => ['USHSS', 'University School of Humanities and Social Sciences'],
    'iintm' => ['IITM', 'Institute of Innovation in Technology and Management'],
    'iitm' => ['IITM', 'Institute of Information Technology & Management'],
];
$cl_extra = [
    'tiips' => ['area' => 'Greater Noida', 'page' => '/tiips-admission.php', 'courses' => 'B.Tech CSE, IT, CSE-AIML'],
    'tribhuvan' => ['area' => 'Neemrana, Rajasthan', 'page' => '/tribhuvan-admission.php', 'courses' => 'B.Tech CSE, AI & ML, AI & DS'],
    'mabs' => ['area' => 'Rohini, Delhi', 'page' => '/maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php', 'courses' => 'PGDM (AICTE diploma, not an IPU degree)'],
];
// Courses run outside GGSIPU, shown after the IPU ones.
$cl_more = ['ndim' => 'PGDM (AICTE diploma, not an IPU degree)'];
$cl_dwarka = ['college-ggsipu', 'GGSIPU Dwarka campus, New Delhi', 'GGSIPU Dwarka campus'];
$cl_east = ['college-usar', 'GGSIPU East Delhi campus, Surajmal Vihar', 'GGSIPU East Delhi campus'];
$cl_surajmal = ['explore-MSIT-and-MSI-janakpuri', 'Maharaja Surajmal Group of Institutions gate, Janakpuri, Delhi', ''];
$cl_photos = [ // key => [file, alt, caption]
    'usict' => $cl_dwarka, 'uslls' => $cl_dwarka, 'usms' => $cl_dwarka,
    'usar' => $cl_east, 'usmc' => $cl_east, 'ushss' => $cl_dwarka,
    'msit' => $cl_surajmal, 'msi' => $cl_surajmal,
    'mait' => ['college-mait', 'MAIT administrative block, Rohini, Delhi', ''],
    'bpit' => ['college-bpit', 'Bhagwan Parshuram Institute of Technology, Rohini, Delhi', ''],
    'bvcoe' => ['college-bvp', 'Bharati Vidyapeeth\'s College of Engineering, Paschim Vihar, Delhi', ''],
    'bvicam' => ['college-bvp', 'BVICAM building, shared with Bharati Vidyapeeth\'s College of Engineering, Paschim Vihar, Delhi', ''],
    'vips' => ['college-vips', 'VIPS-TC campus, Pitampura, Delhi', ''],
    // Below: from each college's own website, sources in docs/college-photo-sources.md
    'echelon' => ['college-echelon', 'Echelon Institute of Technology campus, Faridabad', ''],
    'jemtec' => ['college-jemtec', 'JEMTEC campus, Greater Noida', ''],
    'tribhuvan' => ['college-tribhuvan', 'Tribhuvan College main gate, Neemrana', ''],
    'gnit' => ['college-gnit', 'Greater Noida Institute of Technology (GNIT) building', ''],
    'sbit' => ['college-sbit', 'Shri Balwant Institute of Technology campus, Sonipat', ''],
    'gibs' => ['college-gibs', 'Gitarattan International Business School building, Rohini, Delhi', ''],
    'dme' => ['college-dme', 'Delhi Metropolitan Education (DME) building, Noida', ''],
    'cpj' => ['college-cpj', 'CPJ College of Higher Studies building, Narela, Delhi', ''],
    'rdias' => ['college-rdias', 'Rukmini Devi Institute of Advanced Studies courtyard, Rohini, Delhi', ''],
    'jims-vk' => ['college-jims-vk', 'JIMS Vasant Kunj building, Delhi', ''],
    'jims-kalkaji' => ['college-jims-kalkaji', 'JIMS Kalkaji building, Delhi', ''],
    'mabs' => ['college-mabs', 'Maharaja Agrasen Business School campus, Rohini, Delhi', ''],
    'dspsr' => ['college-dspsr', 'DSPSR entrance gate and building, Delhi', ''],
    'gtb4cec' => ['college-gtb4cec', 'Guru Tegh Bahadur 4th Centenary Engineering College building, Delhi', ''],
    'dias' => ['college-dias', 'Delhi Institute of Advanced Studies building, Rohini, Delhi', ''],
    'fairfield' => ['college-fairfield', 'Fairfield Institute of Management & Technology campus, Kapashera, Delhi', ''],
    'adgips' => ['college-adgips', 'ADGIPS (ADGITM) campus, Shastri Park, Delhi', ''],
    'gtbit' => ['college-gtbit', 'Guru Tegh Bahadur Institute of Technology building, Rajouri Garden, Delhi', ''],
    'tips' => ['college-tips', 'Trinity Institute of Professional Studies building, Dwarka, Delhi', ''],
    'jims' => ['college-jims', 'JIMS Rohini entrance, Delhi', ''],
    'ideal' => ['college-ideal', 'Ideal Institute of Management & Technology building, Delhi', ''],
    'kcc' => ['college-kcc', 'Moot courtroom on the KCC campus, Greater Noida', 'KCC campus'],
    'tecnia' => ['college-tecnia', 'Tecnia Institute of Advanced Studies building, Rohini, Delhi', ''],
    'dtc' => ['college-dtc', 'Delhi Technical Campus from above, Greater Noida', ''],
    'hmr' => ['college-hmr', 'HMR Institute of Technology and Management building and buses, Hamidpur, Delhi', ''],
    'sirifort' => ['college-sirifort', 'Sirifort Institute of Management Studies building, Rohini, Delhi', ''],
    'iintm' => ['college-iintm', 'Institute of Innovation in Technology and Management building, Janakpuri, Delhi', ''],
    'ndim' => ['college-ndim', 'New Delhi Institute of Management building, Tughlakabad, Delhi', ''],
    'tiips' => ['college-tiips', 'Trinity Institute of Innovations in Professional Studies building, Greater Noida', ''],
    'sgtbimit' => ['college-sgtbimit', 'Students in the SGTBIMIT library, Delhi', ''],
    'bcips' => ['college-bcips', 'Conference at Banarsidas Chandiwala Institute of Professional Studies, Delhi', ''],
    'maims' => ['college-maims', 'MAIMS auditorium building, Rohini, Delhi', ''],
];

function college_list_courses(array $c, string $group): string {
    if ($group === 'engineering') {
        $short = ['Computer Science & Engineering (CSE)' => 'CSE', 'Information Technology (IT)' => 'IT', 'Electronics & Communication (ECE)' => 'ECE',
            'Electrical & Electronics (EEE)' => 'EEE', 'AI & Machine Learning' => 'AI & ML', 'AI & Data Science' => 'AI & DS'];
        $b = array_map(fn($x) => $short[$x[0]] ?? $x[0], $c['btech'] ?? []);
        $n = count($b);
        return 'B.Tech ' . implode(', ', array_slice($b, 0, $n === 5 ? 5 : 4)) . ($n > 5 ? ' and ' . ($n - 4) . ' more' : '');
    }
    $labels = ['mba' => 'MBA', 'bba' => 'BBA', 'bcom' => 'B.Com', 'bca' => 'BCA', 'mca' => 'MCA', 'jmc' => 'BJMC', 'eco' => 'BA Economics', 'eng' => 'BA English', 'ballb' => 'BA LLB', 'bballb' => 'BBA LLB'];
    $show = ['law' => ['ballb', 'bballb'], 'management' => ['mba', 'bba', 'bcom', 'bca'], 'media' => ['jmc', 'bba', 'mca'], 'commerce' => ['bcom', 'eco', 'eng', 'bba', 'bca']][$group];
    $have = array_filter($show, fn($k) => isset($c['seats'][$k]));
    $out = array_map(fn($k) => $labels[$k], $have);
    if ($group === 'law' && preg_match('/LLM/', json_encode($c['more'] ?? []))) $out[] = 'LLM';
    return implode(', ', $out);
}

function college_list_cards(string $group, array $keys): void {
    global $cl_data, $cl_names, $cl_extra, $cl_more, $cl_photos;
    $h = fn($s) => htmlspecialchars($s, ENT_QUOTES);
    echo "<div class=\"cl-grid\">\n";
    foreach ($keys as $key) {
        $c = $cl_extra[$key] ?? $cl_data[$key];
        [$name, $full] = $cl_names[$key];
        $courses = $c['courses'] ?? college_list_courses($c, $group);
        if (isset($cl_more[$key])) $courses .= ', ' . $cl_more[$key];
        $photo = $cl_photos[$key] ?? null;
        echo '<a class="cl-card" href="', $h($c['page']), '" data-find="', $h(strtolower("$name $full {$c['area']} $courses")), '">';
        if ($photo) {
            [$file, $alt, $caption] = $photo;
            [$w, $ht] = getimagesize(__DIR__ . "/../../assets/images/$file.jpg");
            echo '<span class="cl-pic"><picture><source srcset="/assets/images/', $h($file), '.webp" type="image/webp"><img src="/assets/images/', $h($file), '.jpg" alt="', $h($alt), '" width="', $w, '" height="', $ht, '" loading="lazy"></picture>',
                $caption ? '<span class="cl-cap">' . $h($caption) . '</span>' : '', '</span>';
        } else {
            echo '<span class="cl-pic cl-pic--name" aria-hidden="true">', $h($name), '</span>';
        }
        echo '<span class="cl-body"><h3>', $h($name), '</h3><span class="cl-full">', $h($full), '</span><span class="cl-courses">', $h($courses), '</span><span class="cl-area">', $h($c['area']), "</span></span></a>\n";
    }
    echo "</div>\n";
}

function college_list_credits(): void { ?>
<p class="cl-credit">Photos, cropped: BVP and BVICAM (same building) by <a href="https://commons.wikimedia.org/wiki/File:Bvcoe_main.JPG" target="_blank" rel="nofollow noopener">Sumit Dhawan</a> (<a href="https://creativecommons.org/licenses/by-sa/3.0" target="_blank" rel="nofollow noopener">CC BY-SA 3.0</a>), <a href="https://commons.wikimedia.org/wiki/File:VIPS-TC_Campus.jpg" target="_blank" rel="nofollow noopener">VIPS</a> by ThePerfectYellow (<a href="https://creativecommons.org/licenses/by/4.0" target="_blank" rel="nofollow noopener">CC BY 4.0</a>).</p>
<?php } ?>
<style>
.cl-tools{margin:8px 0 20px}
.cl-tools input{width:100%;padding:11px 16px;border-radius:25px;border:2px solid #dde3f5;font-size:16px}
.cl-tools input:focus{border-color:#1a4a9f;outline:2px solid #1a4a9f33}
.cl-chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:12px}
.cl-chips button{padding:9px 16px;border-radius:25px;border:2px solid #1a4a9f;color:#1a4a9f;background:#fff;font-size:14px;font-weight:600;cursor:pointer}
.cl-chips button[aria-pressed=true]{background:#1a4a9f;color:#fff}
.cl-chips button:focus-visible,.cl-card:focus-visible{outline:3px solid #ff6600;outline-offset:2px}
.cl-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px;margin:16px 0 20px}
.cl-card,.cl-card:hover{color:inherit;text-decoration:none}
.cl-card{display:flex;flex-direction:column;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 2px 14px rgba(0,0,0,.08);transition:transform .2s,box-shadow .2s}
.cl-card:hover{transform:translateY(-4px);box-shadow:0 8px 28px rgba(26,74,159,.18)}
.cl-pic{position:relative;display:block;height:150px;flex:none;background:#f0f4ff}
.cl-pic picture{display:block;height:100%}
.cl-pic img{display:block;width:100%;height:100%;object-fit:cover}
.cl-pic--name{display:flex;align-items:center;justify-content:center;padding:0 12px;text-align:center;background:linear-gradient(135deg,#0d1b6e 0%,#1a3a9c 100%);color:#fff;font-size:28px;font-weight:800;line-height:1.2}
.cl-cap{position:absolute;left:0;bottom:0;padding:3px 10px;font-size:12px;line-height:1.5;color:#fff;background:rgba(13,27,110,.85)}
.cl-body{display:flex;flex-direction:column;flex:1;padding:14px 16px 16px;line-height:1.45}
.cl-body h3{margin:0 0 2px;font-size:17px;font-weight:700;color:#0d1b6e}
.cl-full{font-size:13px;color:#4a5568}
.cl-courses{margin:8px 0 12px;font-size:14px;color:#1a1a2e}
.cl-area{margin-top:auto;align-self:flex-start;padding:4px 10px;border-radius:20px;font-size:12px;color:#4a5568;background:#f0f4ff}
.cl-credit{font-size:12px;color:#64748b}
.cl-credit a{color:inherit;text-decoration:underline}
.cl-card[hidden],.cl-group[hidden],.cl-none[hidden]{display:none}
@media (max-width:575px){
.cl-grid{grid-template-columns:minmax(0,1fr);gap:12px}
.cl-card{flex-direction:row}
.cl-pic{width:108px;height:auto;min-height:124px}
.cl-pic img{position:absolute;inset:0}
.cl-pic--name{font-size:16px;padding:0 6px;overflow-wrap:anywhere}
.cl-cap{padding:2px 6px;font-size:10px;line-height:1.3}
.cl-body{min-width:0;padding:12px 14px}
}
@media (prefers-reduced-motion:reduce){.cl-card{transition:none}.cl-card:hover{transform:none}}
</style>
<div class="cl-tools">
  <input type="search" id="clSearch" placeholder="Search a college, area or course" aria-label="Search a college, area or course" autocomplete="off">
  <div class="cl-chips">
    <button type="button" data-show="" aria-pressed="true">All</button>
    <button type="button" data-show="engineering" aria-pressed="false">B.Tech</button>
    <button type="button" data-show="law" aria-pressed="false">Law</button>
    <button type="button" data-show="management" aria-pressed="false">MBA, BBA, B.Com</button>
    <button type="button" data-show="media" aria-pressed="false">BJMC</button>
    <button type="button" data-show="commerce" aria-pressed="false">B.Com, BA</button>
  </div>
  <p class="cl-none" role="status" hidden>No college matches. Clear the search or call 9899991342.</p>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var box = document.getElementById('clSearch'), none = document.querySelector('.cl-none'), show = '',
      chips = document.querySelectorAll('.cl-chips button'), groups = document.querySelectorAll('.cl-group');
  function draw() {
    var words = box.value.toLowerCase().split(/\s+/).filter(Boolean), any = false;
    groups.forEach(function (g) {
      var hit = false;
      g.querySelectorAll('.cl-card').forEach(function (c) {
        var ok = words.every(function (w) { return c.dataset.find.indexOf(w) > -1; });
        c.hidden = !ok; hit = hit || ok;
      });
      g.hidden = !hit || (show && g.dataset.group !== show);
      any = any || !g.hidden;
    });
    none.hidden = any;
  }
  chips.forEach(function (b) {
    b.addEventListener('click', function () {
      show = b.dataset.show;
      chips.forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
      draw();
    });
  });
  box.addEventListener('input', draw);
});
</script>
