{{--
    The cabin: a hand-drawn SVG room (wall, window, bookshelf, sofa with a sleeping cat, fireplace)
    plus an HTML table in the foreground that the book lies on. Day/Night is switched by CSS on
    the .day-only / .night-only / .night-shade classes, and every animation stops with reduced motion.
--}}
<div class="scene" aria-hidden="true">
    <svg class="scene-room" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMax slice" xmlns="http://www.w3.org/2000/svg" focusable="false">
        <defs>
            <linearGradient id="g-wall" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#7d5a38"/>
                <stop offset="1" stop-color="#55381f"/>
            </linearGradient>
            <linearGradient id="g-floor" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#3f2917"/>
                <stop offset="1" stop-color="#241509"/>
            </linearGradient>
            <linearGradient id="g-sky-day" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#78aee2"/>
                <stop offset=".55" stop-color="#bad6ee"/>
                <stop offset="1" stop-color="#f4d7a6"/>
            </linearGradient>
            <linearGradient id="g-sky-night" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#040a1e"/>
                <stop offset="1" stop-color="#15356a"/>
            </linearGradient>
            <linearGradient id="g-dune-1" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#e6bb72"/>
                <stop offset="1" stop-color="#c48f45"/>
            </linearGradient>
            <linearGradient id="g-dune-2" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#b57d36"/>
                <stop offset="1" stop-color="#7d5424"/>
            </linearGradient>
            <linearGradient id="g-sofa" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#2f4f82"/>
                <stop offset="1" stop-color="#1a2f52"/>
            </linearGradient>
            <linearGradient id="g-wood-dark" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#5e3f25"/>
                <stop offset="1" stop-color="#3e2816"/>
            </linearGradient>
            <linearGradient id="g-beam" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#fff1c2" stop-opacity=".5"/>
                <stop offset="1" stop-color="#fff1c2" stop-opacity="0"/>
            </linearGradient>
            <radialGradient id="g-fire" cx=".5" cy=".85" r=".7">
                <stop offset="0" stop-color="#ffb347" stop-opacity=".95"/>
                <stop offset=".45" stop-color="#ff7a1a" stop-opacity=".4"/>
                <stop offset="1" stop-color="#ff7a1a" stop-opacity="0"/>
            </radialGradient>
            <radialGradient id="g-lamp" cx=".5" cy=".5" r=".5">
                <stop offset="0" stop-color="#ffd27a" stop-opacity=".85"/>
                <stop offset="1" stop-color="#ffd27a" stop-opacity="0"/>
            </radialGradient>
            <filter id="f-blur" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="16"/></filter>
            <filter id="f-blur-sm" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="5"/></filter>
        </defs>

        {{-- Wall and floor --}}
        <rect width="1600" height="620" fill="url(#g-wall)"/>
        <path d="M0 60H1600M0 130H1600M0 200H1600M0 270H1600M0 340H1600M0 410H1600M0 480H1600M0 550H1600" stroke="#000" stroke-opacity=".16" stroke-width="2"/>
        <rect y="600" width="1600" height="300" fill="url(#g-floor)"/>
        <path d="M0 660H1600M0 730H1600M0 810H1600" stroke="#000" stroke-opacity=".22" stroke-width="2"/>
        <rect y="596" width="1600" height="14" fill="#3b2614"/>

        {{-- Rug --}}
        <ellipse cx="800" cy="770" rx="560" ry="120" fill="#2b3f6b"/>
        <ellipse cx="800" cy="770" rx="500" ry="96" fill="none" stroke="#e8d4a8" stroke-opacity=".5" stroke-width="6" stroke-dasharray="26 18"/>
        <ellipse cx="800" cy="770" rx="330" ry="60" fill="#35508a"/>

        {{-- Bookshelf --}}
        <g transform="translate(28 70)">
            <rect x="70" y="-46" width="50" height="46" rx="6" fill="#b86b3c"/>
            <ellipse cx="95" cy="-52" rx="46" ry="22" fill="#4f8a5a"/>
            <ellipse cx="68" cy="-66" rx="22" ry="12" fill="#5fa36a"/>
            <ellipse cx="120" cy="-68" rx="24" ry="13" fill="#3f7a4c"/>
            <rect width="190" height="540" rx="6" fill="url(#g-wood-dark)"/>
            <rect x="12" y="12" width="166" height="516" fill="#2f1d10"/>
            <g fill="#5e3f25">
                <rect x="12" y="140" width="166" height="12"/>
                <rect x="12" y="270" width="166" height="12"/>
                <rect x="12" y="400" width="166" height="12"/>
            </g>
            <g>
                <rect x="22" y="56" width="18" height="84" fill="#c0506a"/>
                <rect x="42" y="48" width="22" height="92" fill="#4fc9b0"/>
                <rect x="66" y="62" width="16" height="78" fill="#f2a54a"/>
                <rect x="84" y="50" width="24" height="90" fill="#2a4a7a"/>
                <rect x="110" y="66" width="18" height="74" fill="#7c9a5a"/>
                <rect x="130" y="54" width="20" height="86" fill="#d8c08a"/>
                <rect x="152" y="60" width="18" height="80" fill="#8a4b3a"/>
            </g>
            <g>
                <rect x="22" y="186" width="22" height="84" fill="#5a7fb0"/>
                <rect x="46" y="178" width="18" height="92" fill="#f2a54a"/>
                <rect x="66" y="192" width="26" height="78" fill="#2a4a7a"/>
                <rect x="94" y="184" width="16" height="86" fill="#c0506a"/>
                <rect x="112" y="198" width="22" height="72" fill="#d8c08a"/>
                <rect x="140" y="200" width="30" height="70" fill="#4fc9b0" transform="rotate(-12 155 270)"/>
            </g>
            <g>
                <rect x="22" y="318" width="18" height="82" fill="#8a4b3a"/>
                <rect x="42" y="312" width="24" height="88" fill="#4fc9b0"/>
                <rect x="68" y="326" width="18" height="74" fill="#d8c08a"/>
                <rect x="88" y="308" width="22" height="92" fill="#2a4a7a"/>
                <rect x="112" y="322" width="18" height="78" fill="#c0506a"/>
                <rect x="132" y="316" width="20" height="84" fill="#7c9a5a"/>
                <rect x="154" y="330" width="16" height="70" fill="#f2a54a"/>
            </g>
            <g>
                <rect x="22" y="444" width="140" height="18" rx="3" fill="#c0506a"/>
                <rect x="30" y="464" width="124" height="18" rx="3" fill="#2a4a7a"/>
                <rect x="26" y="484" width="132" height="18" rx="3" fill="#d8c08a"/>
                <rect x="36" y="504" width="110" height="18" rx="3" fill="#4fc9b0"/>
            </g>
        </g>

        {{-- Window with the Tuwaiq dunes outside --}}
        <rect x="210" y="84" width="490" height="12" rx="6" fill="#c9a24a"/>
        <g transform="translate(270 110)">
            <rect x="-16" y="-16" width="372" height="372" rx="8" fill="#8a6a44"/>
            <rect width="340" height="340" fill="url(#g-sky-day)"/>
            <rect class="night-only" width="340" height="340" fill="url(#g-sky-night)"/>
            <circle class="day-only" cx="250" cy="100" r="60" fill="#ffd98a" opacity=".3" filter="url(#f-blur-sm)"/>
            <circle class="day-only" cx="250" cy="100" r="36" fill="#ffd98a"/>
            <g class="night-only" fill="#fff">
                <circle class="star" cx="40" cy="44" r="2.2"/>
                <circle class="star star-2" cx="96" cy="26" r="1.6"/>
                <circle class="star star-3" cx="150" cy="70" r="2.4"/>
                <circle class="star" cx="60" cy="120" r="1.4"/>
                <circle class="star star-2" cx="120" cy="150" r="1.8"/>
                <circle class="star star-3" cx="200" cy="40" r="1.6"/>
                <circle class="star" cx="300" cy="150" r="1.8"/>
                <circle class="star star-2" cx="320" cy="60" r="1.4"/>
                <circle cx="248" cy="96" r="34" fill="#f3e9c6"/>
                <circle cx="266" cy="84" r="30" fill="url(#g-sky-night)"/>
            </g>
            <path d="M0 252C60 220 120 214 180 240S300 272 340 236V340H0Z" fill="url(#g-dune-1)"/>
            <path d="M0 300C80 270 160 290 220 276S320 286 340 300V340H0Z" fill="url(#g-dune-2)"/>
            <g fill="#8a6a44">
                <rect x="164" width="12" height="340"/>
                <rect y="164" width="340" height="12"/>
            </g>
            <path d="M10 10L120 10L10 120Z" fill="#fff" opacity=".1"/>
            <rect x="-30" y="350" width="400" height="16" rx="4" fill="#8a6a44"/>
            <rect x="298" y="322" width="26" height="28" rx="4" fill="#c0756a"/>
            <path d="M311 322c-6-18-12-24-2-36 10 12 6 18 2 36z" fill="#5fa36a"/>
        </g>
        <g fill="#1d3558">
            <path d="M222 92h40v382c-14 8-28 8-40 0z"/>
            <path d="M640 92h40v382c-14 8-28 8-40 0z"/>
        </g>
        <polygon class="day-only" points="270,452 610,452 790,760 150,760" fill="url(#g-beam)"/>

        {{-- Hanging lantern --}}
        <g transform="translate(830 0)">
            <path d="M0 0V70" stroke="#5a4a30" stroke-width="4"/>
            <rect x="-26" y="70" width="52" height="12" rx="3" fill="#c9a24a"/>
            <rect x="-20" y="82" width="40" height="64" rx="6" fill="#ffd27a" opacity=".85"/>
            <rect x="-22" y="80" width="44" height="68" rx="6" fill="none" stroke="#c9a24a" stroke-width="5"/>
            <rect x="-28" y="146" width="56" height="10" rx="3" fill="#c9a24a"/>
            <ellipse class="lamp-flame" cx="0" cy="122" rx="6" ry="10" fill="#fff3c4"/>
        </g>

        {{-- Fireplace --}}
        <g transform="translate(1110 220)">
            <rect width="340" height="430" rx="8" fill="#8f8275"/>
            <g fill="#a79a8c" stroke="#6f6358" stroke-width="2">
                <rect x="10" y="10" width="64" height="40" rx="10"/><rect x="82" y="10" width="54" height="40" rx="10"/><rect x="144" y="10" width="70" height="40" rx="10"/><rect x="222" y="10" width="50" height="40" rx="10"/><rect x="280" y="10" width="50" height="40" rx="10"/>
                <rect x="10" y="58" width="50" height="38" rx="10"/><rect x="68" y="58" width="60" height="38" rx="10"/><rect x="136" y="58" width="54" height="38" rx="10"/><rect x="198" y="58" width="66" height="38" rx="10"/><rect x="272" y="58" width="58" height="38" rx="10"/>
                <rect x="10" y="106" width="50" height="60" rx="10"/><rect x="10" y="174" width="50" height="50" rx="10"/><rect x="10" y="232" width="50" height="60" rx="10"/><rect x="10" y="300" width="50" height="50" rx="10"/>
                <rect x="280" y="106" width="50" height="60" rx="10"/><rect x="280" y="174" width="50" height="50" rx="10"/><rect x="280" y="232" width="50" height="60" rx="10"/><rect x="280" y="300" width="50" height="50" rx="10"/>
            </g>
            <rect x="70" y="100" width="200" height="300" rx="6" fill="#120a06"/>
            {{-- By day the fire is out: only the logs and a little smoke. By night it burns. --}}
            <g class="night-only">
                <ellipse class="fire-glow" cx="170" cy="330" rx="150" ry="120" fill="url(#g-fire)" filter="url(#f-blur)"/>
            </g>
            <rect x="95" y="330" width="150" height="26" rx="13" fill="#5a3a22" transform="rotate(-8 170 343)"/>
            <rect x="95" y="342" width="150" height="26" rx="13" fill="#6b4529" transform="rotate(10 170 355)"/>
            <g class="smoke day-only" fill="none" stroke="#b9b2a8" stroke-width="7" stroke-linecap="round">
                <path class="smoke-1" d="M150 330c-14-24 14-40 0-70"/>
                <path class="smoke-2" d="M175 326c-14-24 14-40 0-70"/>
                <path class="smoke-3" d="M200 332c-14-24 14-40 0-70"/>
            </g>
            <g class="flames night-only" transform="translate(170 346)">
                <path class="flame flame-a" d="M0 0C-40-30-44-90-10-120-16-80 10-70 6-40 20-60 36-90 30-130 60-90 48-30 0 0Z" fill="#ff7a1a"/>
                <path class="flame flame-b" d="M0 0C-26-24-28-64-6-84-10-56 8-48 4-28 14-42 24-64 20-90 40-62 30-22 0 0Z" fill="#ffb347"/>
                <path class="flame flame-c" d="M0 0C-12-14-14-36-2-50-4-32 6-28 4-16 10-24 14-36 12-52 22-36 16-12 0 0Z" fill="#ffe08a"/>
            </g>
            <rect x="-20" y="-14" width="380" height="24" rx="4" fill="#5e3f25"/>
            <g transform="translate(40 -60)">
                <rect width="14" height="46" rx="3" fill="#f3e9c6"/>
                <ellipse class="candle-flame" cx="7" cy="-8" rx="4" ry="8" fill="#ffd27a"/>
                <rect x="30" y="10" width="14" height="36" rx="3" fill="#f3e9c6"/>
                <ellipse class="candle-flame candle-flame-2" cx="37" cy="2" rx="4" ry="8" fill="#ffd27a"/>
            </g>
            <rect x="240" y="-72" width="60" height="58" rx="3" fill="#c9a24a"/>
            <rect x="248" y="-64" width="44" height="42" fill="#2a4a7a"/>
            <circle cx="270" cy="-46" r="8" fill="#f2a54a"/>
            <rect x="-10" y="400" width="360" height="30" rx="4" fill="#7a6d60"/>
        </g>

        {{-- Sofa with a sleeping cat --}}
        <g transform="translate(540 390)">
            <rect x="30" width="460" height="150" rx="26" fill="url(#g-sofa)"/>
            <rect x="20" y="130" width="480" height="90" rx="18" fill="#27446f"/>
            <path d="M260 140V210" stroke="#1a2f52" stroke-width="4"/>
            <rect y="100" width="60" height="130" rx="24" fill="#1d3558"/>
            <rect x="460" y="100" width="60" height="130" rx="24" fill="#1d3558"/>
            <g fill="#3b2614">
                <rect x="40" y="226" width="16" height="26" rx="4"/>
                <rect x="464" y="226" width="16" height="26" rx="4"/>
            </g>
            <rect x="70" y="60" width="92" height="92" rx="14" fill="#e2a84a" transform="rotate(-6 116 106)"/>
            <rect x="360" y="60" width="92" height="92" rx="14" fill="#4fc9b0" transform="rotate(5 406 106)"/>
            <path d="M440 96c40-10 70-4 92 10v70c-24 10-58 10-92 0z" fill="#efe3c8"/>
            <path d="M452 120h70M452 140h70M452 160h70" stroke="#d9c7a0" stroke-width="2"/>
            <g class="cat" transform="translate(230 150)">
                <path class="cat-tail" d="M96-4c30-4 44-30 30-48" stroke="#d98b3f" stroke-width="12" stroke-linecap="round" fill="none"/>
                <ellipse cx="40" cy="-10" rx="60" ry="28" fill="#d98b3f"/>
                <path d="M30-30v14M50-32v16M70-26v10" stroke="#b96a2a" stroke-width="4" stroke-linecap="round"/>
                <circle cx="-10" cy="-18" r="24" fill="#d98b3f"/>
                <polygon points="-30,-34 -26,-54 -14,-36" fill="#d98b3f"/>
                <polygon points="6,-36 12,-56 20,-36" fill="#d98b3f"/>
                <path d="M-24-16q6 4 12 0M-4-16q6 4 12 0" stroke="#5a3a22" stroke-width="2" fill="none"/>
            </g>
        </g>

        {{-- Night: the room darkens and only the fire and the lantern keep glowing --}}
        <rect class="night-shade" width="1600" height="900" fill="#071226"/>
        <g class="night-only">
            <ellipse class="fire-glow" cx="1280" cy="560" rx="380" ry="280" fill="url(#g-fire)" filter="url(#f-blur)"/>
            <circle cx="830" cy="125" r="170" fill="url(#g-lamp)" filter="url(#f-blur)" opacity=".75"/>
        </g>
    </svg>

    {{-- Dust drifting in the sunbeam (day) and embers rising from the fire (night); hidden on small screens. --}}
    @php
        // [left %, top %, size px, duration s, delay s]
        $motes = [
            [16, 30, 3, 9, -1], [20, 44, 2, 11, -4], [24, 36, 4, 8, -6], [28, 52, 2, 10, -2],
            [31, 28, 3, 12, -8], [34, 46, 2, 9, -3], [37, 38, 3, 7, -5], [40, 56, 2, 11, -9],
            [18, 58, 3, 8, -7], [26, 42, 2, 10, -1], [36, 32, 2, 9, -6], [42, 48, 3, 12, -3],
        ];
        $embers = [
            [77, 58, 3, 4, -1], [79, 60, 2, 5, -3], [81, 57, 4, 4, -2], [83, 61, 2, 6, -4],
            [85, 59, 3, 5, -1], [78, 62, 2, 4, -5], [82, 63, 3, 6, -2], [80, 56, 2, 5, -4],
            [84, 64, 3, 4, -3], [76, 61, 2, 6, -5],
        ];
    @endphp
    <div class="motes day-only">
        @foreach ($motes as [$x, $y, $size, $duration, $delay])
            <i style="--x: {{ $x }}%; --y: {{ $y }}%; --s: {{ $size }}px; --t: {{ $duration }}s; --d: {{ $delay }}s"></i>
        @endforeach
    </div>
    <div class="embers night-only">
        @foreach ($embers as [$x, $y, $size, $duration, $delay])
            <i style="--x: {{ $x }}%; --y: {{ $y }}%; --s: {{ $size }}px; --t: {{ $duration }}s; --d: {{ $delay }}s"></i>
        @endforeach
    </div>

    {{-- The table the book lies on --}}
    <div class="scene-table"></div>
    <div class="scene-table-edge"></div>

    <div class="scene-shade"></div>
    <div class="candle"></div>
</div>
