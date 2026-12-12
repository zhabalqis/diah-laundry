<style>
.sx{--navy:#0b3a5c;--blue:#1e7fd6;--teal:#27b5c4;--line:#e3edf5;--muted:#5b7a93;display:flex;flex-direction:column;gap:20px;padding:24px 0 40px;color:var(--navy)}
.sx.emb{padding:0;margin:0 0 20px}
.sx *{box-sizing:border-box}
.sx .crumb{font-size:.8rem;color:#8aa3b6;margin-bottom:4px}
.sx h1{margin:0 0 4px;font-size:1.9rem;letter-spacing:-.4px;line-height:1.15}
.sx h2{margin:0;font-size:1.05rem}
.sx h3{margin:22px 0 8px;font-size:.98rem}
.sx .sub{color:var(--muted);margin:0}
.sx .d{color:var(--muted);font-size:.84rem;margin:2px 0 0}
.sx .head{display:flex;justify-content:space-between;align-items:flex-end;gap:14px;flex-wrap:wrap}
.sx .acts{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.sx .acts form{margin:0}
.sx select,.sx .btn2{font:inherit;font-weight:600;font-size:.92rem;padding:10px 16px;border-radius:12px;border:1px solid #d3e3ef;background:#fff;color:var(--navy);cursor:pointer;text-decoration:none;display:inline-flex;gap:8px;align-items:center}
.sx .btn2:hover{background:#f1f8fd}
.sx .btn2.pri{background:var(--blue);border-color:var(--blue);color:#fff}
.sx .btn2.pri:hover{background:#176bb3}
.sx select:focus-visible,.sx .btn2:focus-visible{outline:3px solid #7fbbf0;outline-offset:2px}
.sx .kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:16px}
.sx .kpi{background:#fff;border:1px solid var(--line);border-radius:16px;padding:16px 18px;display:flex;gap:14px;align-items:center;box-shadow:0 2px 10px #0b3a5c0a}
.sx .kpi .ico{width:44px;height:44px;border-radius:12px;display:grid;place-items:center;background:#e6f3fc;color:var(--blue);font-weight:800;flex:none}
.sx .kpi .ico.g{background:#fff1cf;color:#a86e00}.sx .kpi .ico.t{background:#dff6f6;color:#168a95}.sx .kpi .ico.v{background:#ece9fb;color:#5b4bc4}
.sx .kpi small{display:block;color:var(--muted);font-size:.8rem}
.sx .kpi b{display:block;font-size:1.3rem;line-height:1.25;overflow-wrap:anywhere}
.sx .kpi em{display:block;font-style:normal;color:#8aa3b6;font-size:.76rem}
.sx .card2{background:#fff;border:1px solid var(--line);border-radius:18px;padding:20px 22px;box-shadow:0 2px 10px #0b3a5c0a;min-width:0}
.sx .hd{display:flex;justify-content:space-between;align-items:flex-start;gap:10px;margin-bottom:14px}
.sx .lnk{color:var(--blue);font-weight:700;font-size:.86rem;text-decoration:none;white-space:nowrap}
.sx .cols{display:grid;grid-template-columns:1.7fr 1fr;gap:20px}
.sx .cols2{display:grid;grid-template-columns:1fr 1fr;gap:20px}
@media(max-width:900px){.sx .cols,.sx .cols2{grid-template-columns:1fr}}
.sx .tw{overflow-x:auto}
.sx table{width:100%;border-collapse:collapse;min-width:560px}
.sx th{text-align:left;font-size:.72rem;letter-spacing:.06em;text-transform:uppercase;color:#7d97ac;padding:10px 12px;border-bottom:1px solid var(--line);white-space:nowrap}
.sx td{padding:12px;border-bottom:1px solid #eef4f9;vertical-align:middle}
.sx tr.win td{background:#fffaf0}
.sx tr:last-child td{border-bottom:0}
.sx .nm b{display:block}.sx .nm small{color:#7d97ac}
.sx .rk{width:30px;height:30px;border-radius:50%;display:grid;place-items:center;font-weight:800;font-size:.85rem;background:#eef3f8;color:#5b7a93}
.sx .rk.r1{background:#ffc83d;color:#5a3a00}.sx .rk.r2{background:#cfd8e0;color:#3c4a57}.sx .rk.r3{background:#f2a45b;color:#5c2f00}
.sx .bar{display:flex;align-items:center;gap:10px;height:auto;margin-top:0;padding:5px 12px;border-radius:999px}
.sx .bar b{line-height:1.3;white-space:nowrap}
.sx .bar i{flex:1;min-width:80px;height:8px;background:#e8f1f8;border-radius:6px;overflow:hidden}
.sx .bar i span{display:block;height:100%;background:linear-gradient(90deg,var(--blue),var(--teal))}
/* Tabel 10 Pelanggan Terbaik: muat satu halaman, nama tidak turun ke bawah */
.sx table.top10{min-width:0;width:100%;font-size:.92rem}
.sx table.top10 th{padding:9px 6px;font-size:.66rem;line-height:1.25}
.sx table.top10 td{padding:8px 6px;white-space:nowrap}
.sx table.top10 td.nm b{display:inline;white-space:nowrap}
.sx table.top10 .bar{padding:4px 10px;gap:8px}
.sx table.top10 .bar i{min-width:36px}
.sx table.top10 .bar b{font-size:.9rem}
.sx table:has(.bar){min-width:0;width:100%;font-size:.92rem}
.sx table:has(.bar) th{padding:9px 6px;font-size:.66rem;line-height:1.25}
.sx table:has(.bar) td{padding:8px 6px;white-space:nowrap}
.sx table:has(.bar) td.nm b{display:inline;white-space:nowrap}
.sx table:has(.bar) .bar{padding:4px 10px;gap:8px}
.sx table:has(.bar) .bar i{min-width:36px}
.sx table:has(.bar) .bar b{font-size:.9rem}
.sx table.top10 th:nth-child(n+3):nth-child(-n+5){text-align:center}
.sx table.top10 td:nth-child(n+3):nth-child(-n+5){text-align:center}
.sx table:has(.bar) th:nth-child(n+3):nth-child(-n+5){text-align:center}
.sx table:has(.bar) td:nth-child(n+3):nth-child(-n+5){text-align:center}
.sx .chip{display:inline-flex;gap:6px;align-items:center;font-size:.78rem;font-weight:700;padding:4px 10px;border-radius:999px;background:#eef3f8;color:#5b7a93;white-space:nowrap}
.sx .chip.ok{background:#d9f3ea;color:#127a55}.sx .chip.gold{background:#fff1cf;color:#8a5a00}.sx .chip.kode{background:#e6f3fc;color:var(--blue)}
.sx .sk{display:inline-grid;place-items:center;width:26px;height:26px;border-radius:8px;background:#e6f3fc;color:var(--blue);font-weight:800;font-size:.85rem;margin-left:8px}
.sx .sk.s5{background:#d9f3ea;color:#127a55}.sx .sk.s1{background:#ffe8e6;color:#b03a2a}
.sx .bw{display:flex;height:12px;border-radius:8px;overflow:hidden;gap:2px;margin:4px 0 16px}
.sx .bw span{display:block}
.sx .leg{display:flex;flex-direction:column;gap:12px}
.sx .leg div{display:flex;align-items:center;gap:10px;font-size:.92rem}
.sx .leg i{width:10px;height:10px;border-radius:3px;flex:none}
.sx .leg em{margin-left:auto;font-style:normal;font-weight:800}
.sx .steps{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:14px}
.sx .steps li{display:flex;gap:12px;align-items:flex-start}
.sx .steps .c{flex:none;width:26px;height:26px;border-radius:50%;display:grid;place-items:center;font-size:.78rem;font-weight:800;border:2px solid #d3e3ef;color:#8aa3b6}
.sx .steps .c.ok{background:var(--blue);border-color:var(--blue);color:#fff}
.sx .steps b{display:block;font-size:.92rem}.sx .steps small{color:var(--muted)}
.sx .reward{background:#fff8e1;border:1px solid #f3dc9a;border-radius:18px;padding:18px 22px;display:flex;gap:18px;align-items:center}
.sx .reward .pct{font-size:2rem;font-weight:800;color:#a86e00;background:#ffe9a8;border-radius:16px;padding:8px 18px;line-height:1.1;white-space:nowrap}
.sx .reward p{margin:4px 0 0;color:#5b4a1a;line-height:1.55}
.sx .kosong{color:var(--muted);text-align:center;padding:26px 8px;margin:0}
.sx .rumus{background:#f3f9fc;border-radius:14px;padding:14px 18px;line-height:1.9}
.sx .catatan{color:var(--muted);font-size:.86rem;margin:12px 0 0}
.sx .reward-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:14px;margin-bottom:16px}.sx .reward-grid .reward{margin:0;padding:14px 18px}.sx .reward-grid .reward h2{font-size:1rem;margin:0}.sx .reward.t2{background:#f1f5f9;border-color:#d3dde7}.sx .reward.t2 .pct{background:#dbe4ec;color:#3c4a57}.sx .reward.t3{background:#fff1e4;border-color:#f1cfa8}.sx .reward.t3 .pct{background:#fbd9b8;color:#7a3f00}
@media(max-width:600px){.sx .reward{flex-direction:column;align-items:flex-start}}
@media print{.sx .acts,.sx .lnk{display:none}}
.sx .nm small{display:block}
.sx small.fx{display:block;color:#7d97ac;font-size:.74rem;font-weight:400;margin-top:2px;white-space:nowrap}
.sx .flow{display:grid;grid-template-columns:repeat(5,1fr);gap:12px}
.sx .fs{position:relative;background:#f3f9fc;border-radius:14px;padding:14px;display:flex;flex-direction:column;gap:3px}
.sx .fs .n{width:26px;height:26px;border-radius:50%;background:var(--blue);color:#fff;font-weight:800;font-size:.8rem;display:grid;place-items:center;margin-bottom:4px}
.sx .fs b{font-size:.92rem}
.sx .fs small{color:var(--muted);font-size:.8rem;overflow-wrap:anywhere}
.sx .fs:not(:last-child)::after{content:"›";position:absolute;right:-10px;top:50%;transform:translateY(-50%);color:#9bb5c8;font-size:1.5rem;font-weight:800;z-index:1}
@media(max-width:900px){.sx .flow{grid-template-columns:1fr 1fr}.sx .fs:not(:last-child)::after{display:none}}
.sx .pod{display:grid;grid-template-columns:1fr 1.2fr 1fr;gap:14px;align-items:end}
.sx .pc{background:#f7fbfe;border:1px solid var(--line);border-radius:16px;padding:16px;display:flex;flex-direction:column;align-items:center;text-align:center;gap:6px}
.sx .pc.p1{background:linear-gradient(160deg,#fff8e1,#fff);border-color:#f3dc9a;padding:24px 16px}
.sx .pc .pn{font-size:1.1rem}
.sx .pc.p1 .pn{font-size:1.45rem}
.sx .pc .pv{font-weight:800;color:var(--blue);font-size:1.15rem}
.sx .pc small{color:var(--muted)}
@media(max-width:700px){.sx .pod{grid-template-columns:1fr}}
.sx .rings{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:18px}
.sx .rg{display:flex;gap:14px;align-items:center}
.sx .ring{width:66px;height:66px;border-radius:50%;background:conic-gradient(var(--c) calc(var(--p) * 1%),#e8f1f8 0);display:grid;place-items:center;flex:none}
.sx .ring i{width:50px;height:50px;border-radius:50%;background:#fff;display:grid;place-items:center;font-style:normal;font-weight:800;font-size:.85rem}
.sx .rg b{display:block;font-size:.92rem}
.sx .rg small{color:var(--muted)}
.sx .rumus-s{color:var(--muted);font-size:.86rem;margin:12px 0 0;line-height:1.7}
</style>