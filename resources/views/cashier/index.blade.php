
@php
$rcCss = <<<'CSS'
.rc{background:#fff;color:#000;font-family:"Courier New",ui-monospace,Menlo,Consolas,monospace;font-size:12px;line-height:1.35;width:80mm;max-width:100%;padding:5mm 4mm 4mm;font-weight:600}
.rc.p58{width:58mm;font-size:10.5px;padding:4mm 3mm 3mm}
.rc *{box-sizing:border-box}
.rc .c{text-align:center}
.rc .shop{font-size:1.5em;font-weight:800;text-transform:uppercase;letter-spacing:.05em;line-height:1.15;margin-bottom:3px}
.rc .sub{font-weight:600;font-size:.95em}
.rc .sep{border:0;border-top:1px dashed #000;margin:6px 0}
.rc .sep.solid{border-top:2px solid #000}
.rc .row{display:flex;justify-content:space-between;gap:8px;align-items:baseline}
.rc .row>span:last-child{text-align:right;white-space:nowrap}
.rc .title{text-align:center;font-weight:800;letter-spacing:.2em;text-transform:uppercase;margin:2px 0}
.rc .cols{display:flex;justify-content:space-between;font-weight:800;border-bottom:1px solid #000;padding-bottom:2px;margin-bottom:3px}
.rc .it{margin:0 0 4px}
.rc .it .nm{font-weight:700;word-break:break-word}
.rc .it .calc{display:flex;justify-content:space-between;padding-left:2ch}
.rc .cnt{font-weight:700}
.rc .grand{display:flex;justify-content:space-between;align-items:baseline;font-size:1.55em;font-weight:800;border-top:2px solid #000;border-bottom:2px solid #000;padding:3px 0;margin:6px 0}
.rc .stamp{border:2px solid #000;text-align:center;padding:3px 0;margin:6px 0;font-weight:800;letter-spacing:.12em}
.rc .qr{display:flex;justify-content:center;margin:8px 0 2px}
.rc .qr svg{width:26mm;height:26mm}
.rc.p58 .qr svg{width:22mm;height:22mm}
.rc .bc{margin:8px 0 2px}
.rc .bc svg{display:block;width:100%;height:12mm}
.rc .bc small{display:block;text-align:center;letter-spacing:.15em;margin-top:2px;font-size:.9em}
.rc .foot{text-align:center;font-weight:700;margin-top:4px}
.rc .fine{text-align:center;font-weight:600;font-size:.88em;margin-top:2px}
CSS;
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#15803d">
<title>Point of Sale | {{ $shop }}</title>
<style>
:root{
  --bg:#f3f4f6; --card:#fff; --text:#1f2937; --ink:#111827; --mut:#6b7280; --faint:#9ca3af; --line:#e5e7eb; --soft:#f9fafb; --fill:#f3f4f6;
  --brand:#374151; --brand-d:#111827; --brand-s:#eef0f3; --brand-l:#d1d5db;
  --ok:#166a4a; --ok-s:#e8f3ee; --amb:#8a5a12; --amb-s:#fbf3e2; --red:#b03a3a; --red-s:#fbeded;
  --r:14px; --r-s:10px; --sh:0 1px 2px rgba(17,24,39,.05); --sh2:0 12px 32px -16px rgba(17,24,39,.25);
  --mono:ui-monospace,"SF Mono",Menlo,Consolas,monospace; --safe-b:env(safe-area-inset-bottom,0px);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
[hidden]{display:none!important}
html,body{height:100%}
body{font-family:Inter,"Segoe UI Variable","Segoe UI",system-ui,-apple-system,Roboto,"Helvetica Neue",Arial,sans-serif;background:var(--bg);color:var(--text);font-size:14px;line-height:1.5;letter-spacing:-.005em;-webkit-font-smoothing:antialiased;-webkit-tap-highlight-color:transparent}
a{color:inherit;text-decoration:none}
button,input,select{font:inherit;color:inherit;letter-spacing:inherit}
button{cursor:pointer}
button:disabled{cursor:not-allowed}
:focus-visible{outline:2px solid var(--brand);outline-offset:2px}
.num{font-variant-numeric:tabular-nums}
.ico{width:18px;height:18px;flex:none}
.input{width:100%;padding:.62rem .85rem;border:1px solid var(--line);border-radius:var(--r-s);background:var(--card);outline:none;font-size:16px;transition:border-color .12s,box-shadow .12s}
.input:hover{border-color:var(--brand-l)}
.input:focus{border-color:var(--brand);box-shadow:0 0 0 3px rgba(55,65,81,.14)}
.input:disabled{background:var(--soft);color:var(--faint)}

/* Buttons */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:.45rem;padding:.55rem 1rem;border-radius:var(--r-s);border:1px solid var(--line);background:var(--card);font-weight:600;font-size:.86rem;white-space:nowrap;min-height:40px;box-shadow:var(--sh);transition:background .12s,border-color .12s}
.btn:hover{background:var(--soft);border-color:var(--brand-l)}
.btn:disabled,.btn[aria-disabled="true"]{opacity:.45;pointer-events:none}
.btn.primary,.mbar button{background:var(--ink);border-color:var(--ink);color:#fff;box-shadow:none}
.btn.primary:hover,.mbar button:hover{background:var(--brand);border-color:var(--brand)}
.btn.amber{color:var(--amb);background:var(--amb-s);border-color:#efdfb8;box-shadow:none}
.btn.danger{color:var(--red)}
.btn.danger:hover{background:var(--red-s);border-color:#e8c4c4}
.btn.sm{padding:.4rem .85rem;font-size:.8rem;min-height:36px}
.btn.block{width:100%}
.btn.pay{width:100%;justify-content:space-between;padding:.9rem 1.15rem;font-size:1rem;font-weight:600;min-height:56px;border-radius:12px}
.btn.pay b{font-weight:700}

/* Shell */
.app{height:100vh;height:100dvh;display:flex;flex-direction:column;overflow:hidden}
.bar{flex:none;display:flex;align-items:center;gap:.9rem;height:64px;padding:0 1.4rem;background:var(--card);border-bottom:1px solid var(--line);z-index:20}
.brand{display:flex;align-items:center;gap:.7rem;min-width:0}
.logo{width:36px;height:36px;border-radius:10px;display:grid;place-items:center;background:var(--ink);color:#fff;font-weight:700;flex:none}
.brand strong{display:block;font-size:.96rem;font-weight:650;line-height:1.15;max-width:240px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.brand small{display:block;font-size:.72rem;color:var(--mut)}
.sp{flex:1}
.salesbtn{display:flex;align-items:center;gap:.6rem;padding:.35rem 1rem .35rem .4rem;border:1px solid var(--line);border-radius:999px;background:var(--card);text-align:left}
.salesbtn:hover{background:var(--soft)}
.salesbtn .i{width:30px;height:30px;border-radius:50%;background:var(--fill);color:var(--brand);display:grid;place-items:center}
.salesbtn span{display:block;font-size:.7rem;color:var(--mut);line-height:1.1}
.salesbtn strong{font-size:.9rem;line-height:1.2}
.me{display:flex;align-items:center;gap:.65rem;padding-left:.9rem;border-left:1px solid var(--line)}
.avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--fill);border:1px solid var(--line);color:var(--brand);font-weight:650;font-size:.82rem;flex:none}
.who{line-height:1.2}.who strong{display:block;font-size:.84rem}.who small{display:block;font-size:.72rem;color:var(--mut);text-transform:capitalize}
.signout{padding:.4rem .85rem;border:1px solid var(--line);border-radius:var(--r-s);font-size:.8rem;font-weight:600;color:var(--mut)}
.signout:hover{background:var(--soft);color:var(--text)}

.main{flex:1 1 auto;min-height:0;display:grid;grid-template-columns:minmax(0,1fr) clamp(360px,28vw,430px)}
.catalog{min-width:0;min-height:0;display:flex;flex-direction:column}
.right{min-height:0;display:flex;flex-direction:column;background:var(--card);margin:.8rem .8rem .8rem 0;border:1px solid var(--line);border-radius:18px;box-shadow:var(--sh2);overflow:hidden}

/* Orders strip */
.strip{flex:none;display:flex;gap:.7rem;align-items:stretch;padding:1rem 1.4rem .3rem}
.newo{flex:none;display:flex;gap:.4rem;align-items:center;background:var(--card);border:1px solid var(--line);border-radius:12px;padding:.3rem .3rem .3rem .85rem;box-shadow:var(--sh)}
.newo input{border:0;outline:0;background:none;width:160px;font-size:.88rem;min-width:0}
.chips{display:flex;gap:.5rem;overflow-x:auto;scrollbar-width:none;flex:1;min-width:0;padding:2px}
.chips::-webkit-scrollbar{display:none}
.chip{flex:none;display:flex;flex-direction:column;justify-content:center;min-width:136px;padding:.4rem .85rem;border-radius:12px;background:var(--card);border:1px solid var(--line);box-shadow:var(--sh)}
.chip:hover{border-color:var(--brand-l)}
.chip.on{border-color:var(--ink);box-shadow:0 0 0 1px var(--ink)}
.chip.held{background:var(--amb-s);border-color:#efdfb8}
.chip.held.on{box-shadow:0 0 0 1px var(--amb);border-color:var(--amb)}
.chip b{font-size:.84rem;font-weight:650;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:170px}
.chip small{color:var(--mut);font-size:.74rem;white-space:nowrap}
.chip em{font-style:normal;font-weight:700;color:var(--text)}
.chip.held em{color:var(--amb)}
.nochip{align-self:center;color:var(--mut);font-size:.85rem;padding-left:.3rem}

/* Toolbar */
.tools{flex:none;padding:.7rem 1.4rem .5rem;display:grid;gap:.75rem}
.sr{display:flex;gap:.6rem}
.search{position:relative;flex:1;min-width:0}
.search svg{position:absolute;left:.95rem;top:50%;transform:translateY(-50%);color:var(--faint);pointer-events:none}
.search .input{padding-left:2.7rem;height:46px;border-radius:12px;box-shadow:var(--sh)}
.kbd{position:absolute;right:.8rem;top:50%;transform:translateY(-50%);font:600 .72rem var(--mono);color:var(--faint);border:1px solid var(--line);border-radius:6px;padding:.05rem .45rem;background:var(--soft);pointer-events:none}
.view{display:flex;padding:3px;gap:2px;border:1px solid var(--line);border-radius:12px;background:var(--fill);flex:none}
.view button{width:40px;border:0;border-radius:9px;background:none;display:grid;place-items:center;color:var(--mut)}
.view button.on{background:var(--card);color:var(--ink);box-shadow:var(--sh)}
.cats{display:flex;gap:.4rem;overflow-x:auto;scrollbar-width:none}
.cats::-webkit-scrollbar{display:none}
.cat{flex:none;padding:.4rem 1rem;border-radius:999px;border:1px solid transparent;background:transparent;font-weight:600;font-size:.84rem;color:var(--mut);min-height:36px}
.cat:hover{color:var(--text);background:rgba(17,24,39,.05)}
.cat.on{background:var(--ink);color:#fff}

/* Product grid */
.tiles{flex:1 1 auto;overflow-y:auto;padding:.4rem 1.4rem 1.6rem;display:grid;grid-template-columns:repeat(auto-fill,minmax(176px,1fr));gap:.85rem;align-content:start}
.tile-form{margin:0;min-width:0;width:100%}
.tile{width:100%;min-width:0;height:100%;min-height:210px;padding:.45rem;overflow:hidden;display:flex;flex-direction:column;text-align:left;position:relative;background:var(--card);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--sh);transition:border-color .15s,box-shadow .15s}
.tile:hover{border-color:var(--brand-l);box-shadow:var(--sh2)}
.tile:active{transform:scale(.985)}
.tile:disabled{opacity:.5;transform:none}

.t-image {
    height: 122px;
    width: 100%;
    position: relative;
    overflow: hidden;
    flex: none;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f6f7f9;
    border-radius: 10px;
    padding: 10px;
}

.t-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    display: block;
    mix-blend-mode: multiply;
}

.t-placeholder {
    width: 100%;
    height: 100%;
    display: grid;
    place-items: center;
    color: var(--faint);
    background: #f6f7f9;
    border-radius: 8px;
}

.t-placeholder svg {
    width: 38px;
    height: 38px;
}

.t-placeholder{width:38px;height:38px;display:grid;place-items:center;border-radius:10px;background:var(--card);border:1px solid var(--line);color:var(--faint)}
.t-placeholder svg{width:18px;height:18px}
.t-sku{position:absolute;top:7px;left:7px;max-width:68%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;padding:1px 6px;border-radius:6px;background:rgba(255,255,255,.85);color:var(--mut);font:600 .6rem var(--mono)}
.t-stock{position:absolute;left:7px;bottom:7px;padding:2px 8px;border-radius:999px;font-size:.62rem;font-weight:650;line-height:1.4}
.t-stock.good{background:var(--ok-s);color:var(--ok)}
.t-stock.low{background:var(--amb-s);color:var(--amb)}
.t-stock.out{background:var(--red-s);color:var(--red)}
.t-stock.untracked{background:rgba(255,255,255,.85);color:var(--mut)}
.t-qty{position:absolute;top:7px;right:7px;z-index:2;min-width:24px;height:24px;padding:0 .45rem;border-radius:999px;background:var(--ink);color:#fff;font-weight:700;font-size:.7rem;display:grid;place-items:center}
.t-content{flex:1;min-width:0;padding:.65rem .35rem .3rem;display:flex;flex-direction:column;gap:.15rem}
.t-cat{color:var(--faint);font-size:.7rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.t-name{color:var(--ink);font-size:.88rem;font-weight:650;line-height:1.3;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:2.6em}
.t-foot{display:flex;justify-content:space-between;align-items:center;gap:.4rem;margin-top:auto;padding-top:.35rem}
.t-price{color:var(--ink);font-size:.95rem;font-weight:700;font-variant-numeric:tabular-nums}
.t-add{width:32px;height:32px;border-radius:50%;background:var(--fill);color:var(--ink);display:grid;place-items:center;flex:none;transition:background .15s,color .15s}
.tile:hover .t-add{background:var(--ink);color:#fff}

.tiles.list{grid-template-columns:1fr;gap:.5rem}
.tiles.list .tile{min-height:92px;height:auto;flex-direction:row;align-items:stretch;gap:.4rem}
.tiles.list .t-image{width:92px;height:auto;min-height:80px;padding:6px}
.tiles.list .t-content{padding:.3rem .5rem}
.tiles.list .t-name{min-height:0}
.tiles.list .t-sku,.tiles.list .t-stock{display:none}
.nomatch{grid-column:1/-1;text-align:center;color:var(--mut);padding:2.5rem 1rem}
.empty-msg{color:var(--mut);font-size:.85rem;padding:1rem;text-align:center}

/* Ticket */
.t-head{flex:none;display:flex;justify-content:space-between;align-items:flex-start;gap:.75rem;padding:1.15rem 1.3rem .85rem}
.t-id{font-size:1.1rem;font-weight:700;color:var(--ink);letter-spacing:-.015em}
.t-sub{font-size:.8rem;color:var(--mut);margin-top:.1rem}
.t-x{display:none;width:38px;height:38px;border-radius:var(--r-s);border:1px solid var(--line);background:var(--card);font-size:1.2rem;place-items:center}
.pill{font-size:.74rem;font-weight:650;padding:.2rem .7rem;border-radius:999px;text-transform:capitalize}
.pill.open{background:var(--fill);color:var(--brand-d)}
.pill.held{background:var(--amb-s);color:var(--amb)}
.pill.paid{background:var(--ok-s);color:var(--ok)}
.pill.cancelled{background:var(--red-s);color:var(--red)}
.pay-banner{margin:0 1.3rem .85rem;padding:.7rem .9rem;border-radius:var(--r-s);font-size:.82rem;line-height:1.4}
.pay-banner strong{display:block;margin-bottom:.15rem;font-weight:650}
.pay-banner.wait{background:var(--amb-s);border:1px solid #efdfb8;color:var(--amb)}
.pay-banner.bad{background:var(--red-s);border:1px solid #e8c4c4;color:var(--red)}
.pay-banner.info{background:var(--fill);border:1px solid var(--line);color:var(--brand-d)}
.rename{flex:none;display:flex;gap:.5rem;padding:0 1.3rem .85rem}
.rename .input{padding:.5rem .75rem}
.lines{flex:1 1 auto;overflow-y:auto;padding:0 1.3rem;min-height:110px;border-top:1px solid var(--line)}
.line{display:flex;align-items:center;gap:.75rem;padding:.8rem 0;border-bottom:1px solid var(--line)}
.line:last-child{border-bottom:0}
.li{flex:1;min-width:0}
.li-name{font-weight:600;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.li-sub{font-size:.76rem;color:var(--mut)}
.li-tot{font-weight:700;color:var(--ink);text-align:right;min-width:92px}
.stepper{display:flex;align-items:center;background:var(--fill);border-radius:999px;padding:3px}
.stepper button{width:28px;height:28px;border-radius:50%;border:0;background:transparent;font-weight:700;display:grid;place-items:center;font-size:.95rem}
.stepper button:hover{background:var(--card);box-shadow:var(--sh)}
.stepper button:disabled{opacity:.4}
.stepper span{min-width:26px;text-align:center;font-weight:700}
.foot{flex:none;border-top:1px solid var(--line);background:var(--soft);padding:1rem 1.3rem 1.2rem;display:grid;gap:.8rem}
.foot form{margin:0}
.sums{display:grid;gap:.25rem;font-size:.9rem}
.sums .r{display:flex;justify-content:space-between;color:var(--mut)}
.sums .neg{color:var(--red)}
.sums .tx{font-size:.78rem}
.sums .total{display:flex;justify-content:space-between;align-items:baseline;margin-top:.4rem;padding-top:.6rem;border-top:1px dashed var(--brand-l);font-size:1.5rem;font-weight:700;color:var(--ink);letter-spacing:-.02em}
.paid-box{border:1px solid var(--line);border-radius:var(--r-s);background:var(--card);padding:.65rem .85rem;display:grid;gap:.25rem;font-size:.86rem}
.paid-box .r{display:flex;justify-content:space-between;color:var(--mut)}
.paid-box .bal{display:flex;justify-content:space-between;align-items:baseline;font-weight:700;font-size:1.05rem;color:var(--ink);border-top:1px dashed var(--line);padding-top:.35rem;margin-top:.2rem}
.disc{display:flex;gap:.5rem;align-items:center}
.disc label{font-size:.8rem;color:var(--mut);font-weight:600}
.disc .input{padding:.45rem .7rem}
.row3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:.5rem}
.none{flex:1;display:grid;place-items:center;text-align:center;padding:2rem;color:var(--mut)}
.none svg{color:var(--faint);margin-bottom:.7rem}
.none strong{display:block;color:var(--ink);margin-bottom:.2rem}

/* Receipt panel */
.rc-tools{flex:none;display:flex;gap:.6rem;align-items:center;padding:0 1.3rem .85rem}
.seg{display:inline-flex;padding:3px;gap:2px;border-radius:var(--r-s);background:var(--fill)}
.seg a{padding:.3rem .85rem;border-radius:8px;font-size:.8rem;font-weight:600;color:var(--mut)}
.seg a.on{background:var(--card);color:var(--ink);box-shadow:var(--sh)}
.rc-note{font-size:.78rem;color:var(--mut);margin-left:auto}
.rc-stage{flex:1 1 auto;min-height:0;overflow:auto;background:var(--fill);border-top:1px solid var(--line);padding:1.2rem 1rem 1.6rem;display:flex;justify-content:center;align-items:flex-start}
.rc-foot{flex:none;display:flex;gap:.55rem;padding:.9rem 1.3rem;border-top:1px solid var(--line)}
.rc-foot .btn{flex:1}
#ticket .rc{box-shadow:0 8px 20px -12px rgba(17,24,39,.4);-webkit-mask:conic-gradient(from -45deg at bottom,#0000,#000 1deg 89deg,#0000 90deg) 50%/14px 100%;mask:conic-gradient(from -45deg at bottom,#0000,#000 1deg 89deg,#0000 90deg) 50%/14px 100%;padding-bottom:7mm}
{!! $rcCss !!}

/* Dialogs */
.overlay{position:fixed;inset:0;z-index:50;background:rgba(17,24,39,.45);backdrop-filter:blur(4px);overflow-y:auto;padding:1.2rem;display:flex;justify-content:center;align-items:flex-start}
.dlg{background:var(--card);width:100%;max-width:440px;border-radius:20px;margin:auto;box-shadow:0 30px 60px -24px rgba(17,24,39,.5);overflow:hidden}
.overlay.side{justify-content:flex-end;padding:.8rem}
.overlay.side .dlg{max-width:420px;height:100%;margin:0;display:flex;flex-direction:column}
.dh{display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;padding:1.15rem 1.4rem;border-bottom:1px solid var(--line);flex:none}
.dh h3{font-size:1.08rem;font-weight:700;color:var(--ink)}
.dh p{font-size:.8rem;color:var(--mut);margin-top:.1rem}
.x{width:36px;height:36px;border-radius:50%;border:0;background:var(--fill);font-size:1.15rem;display:grid;place-items:center;color:var(--mut);flex:none}
.x:hover{background:var(--line);color:var(--ink)}
.pay-f{display:grid;gap:1.05rem;padding:1.25rem 1.4rem}
.due{display:flex;justify-content:space-between;align-items:baseline;padding:1rem 1.15rem;border-radius:var(--r);background:var(--soft);border:1px solid var(--line);color:var(--mut)}
.due strong{font-size:1.7rem;font-weight:700;color:var(--ink);letter-spacing:-.02em}
.due small{display:block;font-size:.76rem;font-weight:600;color:var(--mut)}
.segp{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.55rem}
.segp label{position:relative;min-width:0}
.segp input{position:absolute;opacity:0;pointer-events:none}
.segp span{display:flex;align-items:center;justify-content:center;gap:.35rem;padding:.8rem .35rem;border:1.5px solid var(--line);border-radius:var(--r-s);font-weight:650;font-size:.9rem;cursor:pointer;min-height:50px;transition:border-color .12s,background .12s}
.segp input:checked+span{border-color:var(--ink);background:var(--soft);color:var(--ink)}
.segp input:focus-visible+span{outline:2px solid var(--brand);outline-offset:2px}
.segp input:disabled+span{opacity:.4;cursor:not-allowed}
.lbl{font-size:.82rem;font-weight:600;display:block;margin-bottom:.35rem}
.pay-f .input{font-size:1.1rem;font-weight:600;padding:.72rem .9rem}
.quick{display:grid;grid-template-columns:repeat(4,1fr);gap:.4rem;margin-top:.55rem}
.quick button{padding:.6rem .2rem;border:1px solid var(--line);border-radius:var(--r-s);background:var(--card);font-weight:600;font-size:.85rem}
.quick button:hover{background:var(--soft);border-color:var(--brand-l)}
.chg{display:flex;justify-content:space-between;align-items:center;margin-top:.65rem;padding:.7rem 1rem;border-radius:var(--r-s);background:var(--soft);border:1px solid var(--line)}
.chg strong{font-size:1.1rem}
.chg.ok strong{color:var(--ok)}
.chg.short strong{color:var(--red)}
.hint{font-size:.78rem;color:var(--mut);margin-top:.45rem}
.credit-note{padding:.7rem .85rem;border:1px solid var(--line);border-radius:var(--r-s);background:var(--soft);font-size:.8rem;color:var(--mut)}

/* Credit customer dropdown — styled to match the POS custom dropdowns */
.credit-customer-dropdown{position:relative;width:100%}
.credit-customer-source{position:absolute!important;width:1px!important;height:1px!important;padding:0!important;margin:-1px!important;overflow:hidden!important;clip:rect(0,0,0,0)!important;clip-path:inset(50%)!important;white-space:nowrap!important;border:0!important;opacity:0!important;pointer-events:none!important}
.credit-customer-trigger{width:100%;min-height:46px;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 12px;border:1px solid #d1d5db;border-radius:9px;background:var(--card);color:var(--text);text-align:left;font-size:14px;cursor:pointer;transition:border-color .15s,box-shadow .15s}
.credit-customer-trigger:hover,.credit-customer-dropdown.is-open .credit-customer-trigger{border-color:#16a34a}
.credit-customer-dropdown.is-open .credit-customer-trigger{box-shadow:0 0 0 3px rgba(22,163,74,.10)}
.credit-customer-arrow{width:18px;height:18px;flex:none;color:var(--mut);transition:transform .15s}
.credit-customer-dropdown.is-open .credit-customer-arrow{transform:rotate(180deg)}
.credit-customer-menu{position:absolute;top:calc(100% + 6px);left:0;right:0;z-index:80;max-height:235px;overflow-y:auto;padding:5px;background:var(--card);border:1px solid var(--line);border-radius:9px;box-shadow:0 12px 28px rgba(15,23,42,.14)}
.credit-customer-option{width:100%;display:flex;align-items:center;justify-content:space-between;gap:10px;padding:10px 11px;border:0;border-radius:7px;background:transparent;color:var(--text);text-align:left;font-size:13px;cursor:pointer}
.credit-customer-option:hover,.credit-customer-option.highlighted{background:#f0fdf4;color:#166534}
.credit-customer-option.selected{background:#dcfce7;color:#166534;font-weight:650}
.credit-customer-option:disabled{opacity:.55;cursor:not-allowed}
.credit-customer-option svg{width:16px;height:16px;flex:none}
.credit-customer-empty{padding:12px;color:var(--mut);text-align:center;font-size:13px}
.check{display:flex;gap:.5rem;align-items:center;font-size:.88rem;color:var(--mut)}
.check input{width:18px;height:18px;accent-color:var(--ink)}
.pf{display:grid;grid-template-columns:1fr 2fr;gap:.55rem}
.pay-err{padding:.6rem .8rem;border-radius:var(--r-s);background:var(--red-s);color:var(--red);font-weight:600;font-size:.85rem;border:1px solid #e8c4c4}
.stats{display:grid;grid-template-columns:1fr 1fr 1fr;gap:.6rem;padding:1.1rem 1.4rem;flex:none}
.stat{border:1px solid var(--line);border-radius:var(--r-s);padding:.65rem .75rem;background:var(--soft)}
.stat span{display:block;font-size:.72rem;color:var(--mut)}
.stat strong{font-size:.95rem;color:var(--ink)}
.stat.ok strong{color:var(--ok)}
.stat.big{grid-column:1/-1;background:var(--ink);border-color:var(--ink)}
.stat.big span{color:#c4c9d1}
.stat.big strong{font-size:1.5rem;color:#fff;letter-spacing:-.02em}
.sl{flex:1;overflow-y:auto;padding:0 1.4rem 1.2rem}
.sl h4{font-size:.8rem;color:var(--mut);font-weight:600;padding:.4rem 0}
.sale{display:flex;justify-content:space-between;align-items:center;gap:.6rem;padding:.75rem .85rem;border:1px solid var(--line);border-radius:var(--r-s);margin-bottom:.45rem}
.sale:hover{background:var(--soft)}
.sale small{display:block;color:var(--mut);font-size:.76rem}
.sale .a{text-align:right}

.toast{position:fixed;left:50%;transform:translateX(-50%);bottom:1.2rem;z-index:70;padding:.75rem 1.15rem;border-radius:12px;font-weight:600;box-shadow:0 18px 36px -14px rgba(17,24,39,.5);max-width:min(440px,calc(100vw - 2rem));transition:opacity .35s}
.toast.success{background:var(--ink);color:#fff}
.toast.error{background:var(--red);color:#fff}
.toast.hide{opacity:0}
.mbar{display:none}

/* ---------- Responsive ---------- */
@media (max-width:1180px){.who{display:none}.me{padding-left:.6rem}}
@media (max-width:1023px){
  .main{grid-template-columns:minmax(0,1fr) 340px}
  .tiles{grid-template-columns:repeat(auto-fill,minmax(150px,1fr));padding:.4rem 1rem 1.2rem}
  .strip,.tools{padding-left:1rem;padding-right:1rem}
  .bar{padding:0 1rem}
  .kbd{display:none}
}
@media (min-width:768px) and (max-width:900px){
  .bar{padding-inline:.85rem;gap:.55rem}
  .main{grid-template-columns:minmax(0,1fr) 320px}
  .strip,.tools{padding-left:.8rem;padding-right:.8rem}
  .tiles{grid-template-columns:repeat(auto-fill,minmax(138px,1fr));padding-inline:.8rem;gap:.6rem}
  .t-image{height:100px}
  .newo input{width:110px}
  .right{margin:.6rem .6rem .6rem 0}
}
@media (min-width:1600px){
  .main{grid-template-columns:minmax(0,1fr) 460px}
  .tiles{grid-template-columns:repeat(auto-fill,minmax(205px,1fr));gap:1rem}
  .t-image{height:140px}
}
@media (max-width:767px){
  .app{height:auto;min-height:100dvh;overflow:visible;padding-bottom:calc(92px + var(--safe-b))}
  .bar{position:sticky;top:0;height:56px;padding:0 .7rem;gap:.5rem}
  .brand{gap:.5rem}
  .logo{width:32px;height:32px;border-radius:9px}
  .brand strong{font-size:.9rem;max-width:42vw}
  .brand small,.signout,.salesbtn span{display:none}
  .me{gap:.35rem;padding-left:0;border-left:0}
  .salesbtn{padding:.35rem .7rem .35rem .4rem;min-height:40px}
  .main{display:block}
  .strip{padding:.7rem .7rem .2rem;flex-direction:column;gap:.5rem}
  .newo{width:100%}.newo input{flex:1;width:auto}
  .tools{padding:.5rem .7rem .4rem;position:sticky;top:56px;background:var(--bg);z-index:8}
  .tiles{overflow:visible;grid-template-columns:repeat(2,minmax(0,1fr));gap:.55rem;padding:.4rem .7rem 1rem}
  .tile{min-height:190px;padding:.35rem}
  .t-image{height:104px}
  .t-content{padding:.5rem .3rem .25rem}
  .t-name{font-size:.82rem}
  .t-price{font-size:.88rem}
  .tiles.list{grid-template-columns:1fr}
  .tiles.list .t-image{width:84px;min-height:80px;height:auto}
  .right{position:fixed;left:0;right:0;bottom:0;margin:0;height:calc(92dvh - env(safe-area-inset-top,0px));max-height:900px;z-index:40;border:0;border-radius:20px 20px 0 0;box-shadow:0 -16px 40px -14px rgba(17,24,39,.45);transform:translateY(106%);transition:transform .28s;padding-bottom:var(--safe-b)}
  body.sheet .right{transform:translateY(0)}
  body.sheet{overflow:hidden}
  body.sheet .mbar{display:none}
  .t-x{display:grid}
  .t-head{padding:.9rem 1rem .7rem}
  .rename,.lines{padding-left:1rem;padding-right:1rem}
  .foot{padding:.85rem 1rem calc(.95rem + var(--safe-b))}
  .rc-stage{padding:1rem .6rem 1.4rem}
  .rc-foot{padding:.75rem 1rem calc(.75rem + var(--safe-b))}
  .mbar{display:flex;position:fixed;left:.6rem;right:.6rem;bottom:calc(.6rem + var(--safe-b));z-index:30;padding:.6rem .6rem .6rem 1rem;background:var(--card);border:1px solid var(--line);border-radius:18px;box-shadow:var(--sh2);align-items:center;gap:.75rem}
  .mbar div{flex:1;line-height:1.25}
  .mbar small{display:block;color:var(--mut);font-size:.74rem}
  .mbar strong{font-size:1.1rem;color:var(--ink)}
  .mbar button{padding:.7rem 1.4rem;border-radius:12px;border:0;color:#fff;font-weight:650;min-height:46px}
  .overlay,.overlay.side{padding:0;align-items:flex-end;justify-content:center}
  .dlg,.overlay.side .dlg{border-radius:20px 20px 0 0;margin:0;max-width:none;height:auto;max-height:94dvh;overflow:auto}
  .overlay.side .dlg{height:92dvh}
  .pay-f{padding:1rem 1rem calc(1.2rem + var(--safe-b))}
  .toast{bottom:calc(96px + var(--safe-b))}
}
@media (max-width:420px){
  .brand strong{max-width:34vw}
  .me{gap:.25rem}
  .tiles{gap:.45rem;padding-inline:.55rem}
  .t-image{height:92px}
  .t-add{width:30px;height:30px}
  .t-stock,.t-sku{font-size:.56rem}
  .strip,.tools{padding-inline:.55rem}
  .row3{grid-template-columns:1fr 1fr}
  .stats{padding:.8rem;gap:.45rem}
  .stat{padding:.55rem}
  .due strong{font-size:1.4rem}
}
@media (max-width:380px){.quick{grid-template-columns:repeat(2,1fr)}.pf{grid-template-columns:1fr}.brand strong{max-width:120px}}
@media (max-width:767px) and (orientation:landscape),(max-height:560px) and (orientation:landscape) and (max-width:900px){
  .bar{height:50px}
  .right{height:100dvh;max-height:none;border-radius:0}
  .tools{position:static}
  .tiles:not(.list){grid-template-columns:repeat(3,minmax(0,1fr))}
  .dlg{max-height:100dvh}
}
@media (hover:none){.tile:hover{border-color:var(--line);box-shadow:var(--sh)}.btn:hover{background:var(--card)}.btn.primary:hover{background:var(--ink)}}
@media (prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;animation:none!important;transition:none!important}}

/* Green POS theme overrides: compact surfaces, no shadows or hover lift */
:root{
  --bg:#f5f8f6;
  --card:#ffffff;
  --text:#1f2937;
  --ink:#1f2937;
  --mut:#6b7280;
  --faint:#9ca3af;
  --line:#e4ebe6;
  --soft:#f8fcf9;
  --fill:#f0fdf4;
  --brand:#15803d;
  --brand-d:#14532d;
  --brand-s:#dcfce7;
  --brand-l:#bbf7d0;
  --ok:#15803d;
  --ok-s:#dcfce7;
  --amb:#a16207;
  --amb-s:#fef3c7;
  --red:#b91c1c;
  --red-s:#fee2e2;
  --r:8px;
  --r-s:6px;
  --sh:none;
  --sh2:none;
}
*,
*::before,
*::after{
  box-shadow:none !important;
}
.input:focus,
.credit-customer-dropdown.is-open .credit-customer-trigger{
  box-shadow:none !important;
  border-color:var(--brand);
}
.btn,
.signout,
.salesbtn,
.newo,
.chip,
.search .input,
.right,
.tile,
.dlg,
.overlay .dlg,
.credit-customer-menu,
.mbar{
  box-shadow:none !important;
}
.btn,
.signout,
.credit-customer-trigger,
.input{
  border-radius:6px;
}
.right,
.tile,
.dlg,
.newo,
.chip,
.salesbtn,
.mbar,
.rc-stage{
  border-radius:8px;
}
.btn.primary,
.mbar button,
.logo,
.cat.on,
.t-qty{
  background:var(--brand) !important;
  border-color:var(--brand) !important;
  color:#fff !important;
}
.btn.primary:hover,
.mbar button:hover{
  background:var(--brand-d) !important;
  border-color:var(--brand-d) !important;
}
.btn:hover,
.tile:hover,
.chip:hover,
.salesbtn:hover,
.signout:hover,
.credit-customer-trigger:hover{
  box-shadow:none !important;
}
.tile:hover{
  border-color:var(--brand-l);
}
.tile:active,
.tile:hover:active{
  transform:none !important;
}
.chip.on{
  border-color:var(--brand);
  outline:1px solid var(--brand);
}
.chip.held.on{
  border-color:var(--amb);
  outline:1px solid var(--amb);
}
.view button.on,
.seg a.on{
  color:var(--brand);
  border-color:var(--brand-l);
}
.cat:hover{
  color:var(--brand-d);
  background:#f0fdf4;
}
.btn.amber{
  color:#854d0e;
  background:#fef3c7;
  border-color:#fde68a;
}
.btn.danger{
  color:#b91c1c;
}
.t-stock.good,
.pill.paid,
.chip.held{
  background:var(--ok-s);
  color:var(--brand-d);
}
#ticket .rc{
  box-shadow:none !important;
}
.toast{
  box-shadow:none !important;
}

/* Print: only the receipt prints */
@page{margin:0;size:{{ $paper }}mm auto}
@media print{
  html,body{height:auto;background:#fff}
  .bar,.strip,.tools,.tiles,.t-head,.rc-tools,.rc-foot,.mbar,.toast,.overlay{display:none!important}
  .app,.main,.catalog,.right,.rc-stage{display:block!important;position:static!important;overflow:visible!important;height:auto!important;margin:0!important;transform:none!important;box-shadow:none!important;padding:0!important;border:0!important;border-radius:0!important;background:#fff!important}
  #ticket .rc{box-shadow:none;-webkit-mask:none;mask:none;margin:0;padding:4mm 3mm}
}
</style>
</head>
<body class="{{ $receiptOrd ? 'sheet' : '' }}">

<div class="app">

<header class="bar">
  <div class="brand">
    <div class="logo">{{ strtoupper(mb_substr($shop, 0, 1)) }}</div>
    <div><strong>{{ $shop }}</strong><small>Point of sale</small></div>
  </div>
  <div class="sp"></div>
  <button class="salesbtn" type="button" id="openSales" aria-label="Sales today">
    <span class="i"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/></svg></span>
    <div><span>My sales today</span><strong class="num">{{ $today['sales_fmt'] }}</strong></div>
  </button>
  <div class="me">
    <div class="avatar">{{ $meInit }}</div>
    <div class="who"><strong>{{ $me->name }}</strong><small>{{ $me->role }}</small></div>
    <a class="signout" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logoutForm').submit();">Sign out</a>
    <form id="logoutForm" method="POST" action="{{ route('logout') }}" hidden>@csrf</form>
  </div>
</header>

<div class="main">

  <section class="catalog" aria-label="Menu">

    <div class="strip">
      <form class="newo" method="POST" action="{{ route('cashier.act') }}">
        @csrf
        <input type="hidden" name="action" value="new">
        <input id="tableNo" name="table_no" maxlength="20" placeholder="Table or customer (F2)" aria-label="Table or customer">
        <button class="btn primary sm" type="submit">New order</button>
      </form>
      <div class="chips" aria-label="My held orders">
        @if($heldOrders->isEmpty())
          <span class="nochip">No held orders.</span>
        @endif
        @foreach($heldOrders as $o)
          @php $od = max(0, $o->total - $o->discount); @endphp
          <a class="chip held{{ $selectedId === (int) $o->id ? ' on' : '' }}" href="{{ route('cashier.index', ['order' => $o->id]) }}">
            <b>On hold · #{{ $o->id }}{{ $o->table_no ? ' · ' . $o->table_no : '' }}</b>
            <small>{{ $o->item_count }} items · <em class="num">{{ $m($od) }}</em></small>
          </a>
        @endforeach
      </div>
    </div>

    <div class="tools">
      <div class="sr">
        <div class="search">
          <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
          <input class="input" id="search" type="search" placeholder="Search products" autocomplete="off" aria-label="Search products">
          <span class="kbd">/</span>
        </div>
        <div class="view" role="group" aria-label="Layout">
          <button type="button" class="on" data-view="grid" aria-label="Grid view"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></button>
          <button type="button" data-view="list" aria-label="List view"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
        </div>
      </div>
      <div class="cats">
        <button type="button" class="cat on" data-cat="">All</button>
        @foreach($categories as $c)
          <button type="button" class="cat" data-cat="{{ $c }}">{{ $c }}</button>
        @endforeach
      </div>
    </div>

    @if($products->isEmpty())
      <div class="empty-msg" style="padding:3rem">No products yet. Ask an administrator to add products.</div>
    @else
      <div class="tiles" id="tiles">
        @foreach($products as $p)
          @php
            $qIn = $inCart[$p->id] ?? 0;
            $tracked = (bool) $p->track_stock;
            $stock = (int) $p->stock;
            $reorder = (int) $p->reorder_level;
            if (!$tracked) { $stockClass = 'untracked'; $stockLabel = 'Not tracked'; }
            elseif ($stock <= 0) { $stockClass = 'out'; $stockLabel = 'Out of stock'; }
            elseif ($stock <= $reorder) { $stockClass = 'low'; $stockLabel = $stock . ' left · Low'; }
            else { $stockClass = 'good'; $stockLabel = $stock . ' in stock'; }
          @endphp

          <form class="tile-form" method="POST" action="{{ route('cashier.act') }}" data-name="{{ mb_strtolower($p->name) }}" data-cat="{{ $p->category }}">
            @csrf
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="order_id" value="{{ $selIsOpen ? $selectedId : 0 }}">
            <input type="hidden" name="product_id" value="{{ $p->id }}">

            <button class="tile" type="submit" aria-label="Add {{ $p->name }}" {{ $editLocked ? 'disabled' : '' }}>
              

<span class="t-image">
    @php
    $productImageUrl = !empty($p->image_path)
        ? route('tenant.product-image', [
            'filename' => basename($p->image_path),
        ])
        : null;
@endphp

    @if($productImageUrl)
    <img
    src="{{ $productImageUrl }}?v=1"
    alt="{{ $p->name }}"
    loading="eager"
    decoding="async"
    onerror="this.onerror=null;this.hidden=true;this.parentElement.querySelector('.t-placeholder')?.style.setProperty('display','grid');"
>
@endif

    <span
        class="t-placeholder"
        style="{{ $productImageUrl ? 'display:none' : 'display:grid' }}"
        aria-hidden="true"
    >
        <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.7"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <rect x="3" y="3" width="18" height="18" rx="3"/>
            <circle cx="8.5" cy="8.5" r="1.5"/>
            <path d="m21 15-5-5L5 21"/>
        </svg>
    </span>

    <span class="t-sku">{{ $p->sku ?: 'NO SKU' }}</span>

    <span class="t-stock {{ $stockClass }}">
        {{ $stockLabel }}
    </span>

    @if($qIn)
        <span class="t-qty">×{{ $qIn }}</span>
    @endif
</span>


              <span class="t-content">
                <span class="t-cat">{{ $p->category }}</span>
                <span class="t-name">{{ $p->name }}</span>
                <span class="t-foot">
                  <span class="t-price">{{ $m($p->price) }}</span>
                  <span class="t-add"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span>
                </span>
              </span>
            </button>
          </form>
        @endforeach
        <p class="nomatch" id="noMatch" hidden>No products match your search.</p>
      </div>
    @endif
  </section>

  <aside class="right" id="ticket" aria-label="{{ $receiptOrd ? 'Receipt' : 'Current order' }}">

  @if($receiptOrd)
    @php $r = $receipt; @endphp
    <div class="t-head">
      <div>
        <div class="t-id">Receipt {{ $r['no'] }}</div>
        <div class="t-sub num">{{ $m($r['due']) }}</div>
      </div>
      <div style="display:flex;gap:.5rem;align-items:center">
        <span class="pill {{ $receiptOrd->status }}">{{ $receiptOrd->status }}</span>
        <button class="t-x" type="button" id="ticketClose" aria-label="Close">×</button>
      </div>
    </div>
    <div class="rc-tools">
      <div class="seg" aria-label="Paper width">
        <a class="{{ $paper === '58' ? 'on' : '' }}" href="{{ route('cashier.index', ['receipt' => $receiptId, 'order' => $receiptId, 'paper' => 58]) }}">58 mm</a>
        <a class="{{ $paper === '80' ? 'on' : '' }}" href="{{ route('cashier.index', ['receipt' => $receiptId, 'order' => $receiptId, 'paper' => 80]) }}">80 mm</a>
      </div>
      <span class="rc-note">Prints only the receipt</span>
    </div>
    <div class="rc-stage" id="rcStage" data-close="{{ $closeUrl }}">
      <article class="rc p{{ $paper }}" id="rcPaper">
        <div class="c">
          <div class="shop">{{ $shop }}</div>
          @if($shopAddr)<div class="sub">{!! nl2br(e($shopAddr)) !!}</div>@endif
          @if($shopTel)<div class="sub">Tel: {{ $shopTel }}</div>@endif
          @if($shopPin)<div class="sub">PIN: {{ $shopPin }}</div>@endif
        </div>
        <hr class="sep">
        <div class="title">{{ $r['isPaid'] ? 'Sales Receipt' : 'Order Preview' }}</div>
        <hr class="sep">
        <div class="row"><span>Receipt No</span><span>{{ $r['no'] }}</span></div>
        <div class="row"><span>Order</span><span>#{{ $receiptId }}{{ $receiptOrd->table_no ? ' / ' . $receiptOrd->table_no : '' }}</span></div>
        <div class="row"><span>Date</span><span>{{ \Illuminate\Support\Carbon::parse($r['isPaid'] && $receiptOrd->paid_at ? $receiptOrd->paid_at : $receiptOrd->created_at)->format('d/m/Y H:i') }}</span></div>
        <div class="row"><span>Cashier</span><span>{{ $receiptOrd->staff ?? $me->name }}</span></div>
        @if(! $r['isPaid'])
          <div class="stamp">{{ $receiptOrd->status === 'cancelled' ? 'CANCELLED' : 'NOT PAID' }}</div>
        @endif
        <hr class="sep">
        <div class="cols"><span>ITEM</span><span>AMOUNT</span></div>
        @php $rQty = 0; @endphp
        @foreach($r['items'] as $it)
          @php $rQty += (int) $it->qty; @endphp
          <div class="it">
            <div class="nm">{{ $it->name }}</div>
            <div class="calc"><span>{{ $it->qty }} x {{ number_format($it->price, 2) }}</span><span>{{ number_format($it->price * $it->qty, 2) }}</span></div>
          </div>
        @endforeach
        <hr class="sep">
        <div class="row cnt"><span>Items: {{ count($r['items']) }}</span><span>Qty: {{ $rQty }}</span></div>
        <div class="row"><span>Subtotal</span><span>{{ number_format($receiptOrd->total, 2) }}</span></div>
        @if($receiptOrd->discount > 0)
          <div class="row"><span>Discount</span><span>-{{ number_format($receiptOrd->discount, 2) }}</span></div>
        @endif
        <div class="grand"><span>TOTAL</span><span>{{ $cur }} {{ number_format($r['due'], 2) }}</span></div>
        @if($taxRate > 0)
          <div class="row"><span>{{ $taxLabel }} {{ $taxPct }}% (incl.)</span><span>{{ number_format($r['tax'], 2) }}</span></div>
          <div class="row"><span>Net amount</span><span>{{ number_format($r['due'] - $r['tax'], 2) }}</span></div>
        @endif

        @if($r['pays']->isNotEmpty())
          <hr class="sep">
          @foreach($r['pays'] as $rp)
            <div class="row"><span>{{ $rp->payment_method === 'mpesa' ? 'M-PESA' : 'CASH' }}</span><span>{{ number_format($rp->amount, 2) }}</span></div>
            @if($rp->payment_method === 'mpesa' && $rp->mpesa_receipt)
              <div class="row"><span>M-Pesa Ref</span><span>{{ $rp->mpesa_receipt }}</span></div>
            @endif
          @endforeach
          @if($r['isPaid'] && $receiptOrd->change_due > 0)
            <div class="row"><span>Change</span><span>{{ number_format($receiptOrd->change_due, 2) }}</span></div>
          @endif
          @if(! $r['isPaid'] && $r['balance'] > 0)
            <div class="row cnt"><span>Balance due</span><span>{{ number_format($r['balance'], 2) }}</span></div>
          @endif
        @elseif($r['isPaid'])
          <hr class="sep">
          <div class="row"><span>{{ $receiptOrd->payment_method === 'mpesa' ? 'M-PESA' : 'CASH' }}</span><span>{{ number_format($r['due'], 2) }}</span></div>
        @endif

        <hr class="sep">
        <div class="bc" data-bc="{{ $r['no'] }}"><small>{{ $r['no'] }}</small></div>
        <div class="qr" data-qr="{{ $r['qr'] }}"></div>
        <hr class="sep">
        <div class="foot">{!! nl2br(e($footer)) !!}</div>
        <div class="fine">Goods once sold are not returnable without this receipt.</div>
        <div class="fine">Printed {{ now()->format('d/m/Y H:i') }}</div>
      </article>
    </div>
    <div class="rc-foot">
      <button class="btn primary" type="button" id="printBtn">
        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V3h12v6M6 18H4v-7h16v7h-2"/><rect x="6" y="14" width="12" height="7"/></svg>
        Print receipt
      </button>
      <a class="btn" href="{{ $closeUrl }}">Done</a>
    </div>

  @elseif(! $selected)
    <div class="none">
      <div>
        <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/></svg>
        <strong>No order selected</strong>
        <p>Tap a product to start an order, or pick one from the list above.</p>
      </div>
    </div>

  @else
    <div class="t-head">
      <div>
        <div class="t-id">Order #{{ $selected->id }}</div>
        <div class="t-sub">{{ $selected->table_no ? 'Table ' . $selected->table_no . ' · ' : '' }}{{ \Illuminate\Support\Carbon::parse($selected->created_at)->format('H:i') }}</div>
      </div>
      <div style="display:flex;gap:.5rem;align-items:center">
        <span class="pill {{ $selected->status }}">{{ $selected->status }}</span>
        <button class="t-x" type="button" id="ticketClose" aria-label="Close">×</button>
      </div>
    </div>

    @if($banner)
      <div id="payWait" class="pay-banner {{ $banner[0] }}">
        <strong>{{ $banner[1] }}</strong>
        {{ $banner[2] }}
      </div>
    @endif

    @if($selIsOpen)
      <form class="rename" method="POST" action="{{ route('cashier.act') }}">
        @csrf
        <input type="hidden" name="order_id" value="{{ $selected->id }}">
        <input type="hidden" name="action" value="rename">
        <input class="input" name="table_no" maxlength="20" value="{{ $selected->table_no }}" placeholder="Table or customer name" aria-label="Table or customer name" {{ $editLocked ? 'disabled' : '' }}>
        <button class="btn sm" type="submit" {{ $editLocked ? 'disabled' : '' }}>Save</button>
      </form>
    @endif

    <div class="lines">
      @if($items->isEmpty())
        <p class="empty-msg" style="padding:2.2rem 0">No items yet. Tap a product to add it.</p>
      @endif
      @foreach($items as $it)
        <div class="line">
          <div class="li">
            <div class="li-name">{{ $it->name }}</div>
            <div class="li-sub num">{{ $m($it->price) }} each</div>
          </div>
          @if($selIsOpen)
            <form class="stepper" method="POST" action="{{ route('cashier.act') }}">
              @csrf
              <input type="hidden" name="order_id" value="{{ $selected->id }}">
              <input type="hidden" name="action" value="qty">
              <input type="hidden" name="item_id" value="{{ $it->id }}">
              <button name="qty" value="{{ $it->qty - 1 }}" aria-label="{{ $it->qty === 1 ? 'Remove item' : 'Decrease' }}" {{ $editLocked ? 'disabled' : '' }}>{{ $it->qty === 1 ? '✕' : '−' }}</button>
              <span class="num">{{ $it->qty }}</span>
              <button name="qty" value="{{ $it->qty + 1 }}" aria-label="Increase" {{ $editLocked ? 'disabled' : '' }}>+</button>
            </form>
          @else
            <span class="num" style="color:var(--mut);font-weight:600">× {{ $it->qty }}</span>
          @endif
          <div class="li-tot num">{{ $m($it->price * $it->qty) }}</div>
        </div>
      @endforeach
    </div>

    <div class="foot">
      <div class="sums num">
        <div class="r"><span>Subtotal</span><span>{{ $m($selected->total) }}</span></div>
        @if($selected->discount > 0)
          <div class="r neg"><span>Discount</span><span>−{{ $m($selected->discount) }}</span></div>
        @endif
        @if($taxRate > 0)
          <div class="r tx"><span>{{ $taxLabel }} {{ $taxPct }}% included</span><span>{{ $m($selTax) }}</span></div>
        @endif
        <div class="total"><span>Total</span><span>{{ $m($selDue) }}</span></div>
      </div>

      @if($sum['paid'] > 0 && $selIsOpen)
        <div class="paid-box num">
          @if($sum['cash'] > 0)<div class="r"><span>Paid in cash</span><span>{{ $m($sum['cash']) }}</span></div>@endif
          @if($sum['mpesa'] > 0)<div class="r"><span>Paid by M-Pesa</span><span>{{ $m($sum['mpesa']) }}</span></div>@endif
          <div class="bal"><span>Balance due</span><span>{{ $m($sum['remaining']) }}</span></div>
        </div>
      @endif

      @if($selIsOpen)
        <form class="disc" method="POST" action="{{ route('cashier.act') }}">
          @csrf
          <input type="hidden" name="order_id" value="{{ $selected->id }}">
          <input type="hidden" name="action" value="discount">
          <label for="discAmt">Discount</label>
          <input class="input" id="discAmt" type="number" name="discount" min="0" step="0.01" inputmode="decimal" value="{{ number_format($selected->discount, 2, '.', '') }}" {{ $editLocked ? 'disabled' : '' }}>
          <button class="btn sm" type="submit" {{ $editLocked ? 'disabled' : '' }}>Apply</button>
        </form>

        <button class="btn primary pay" type="button" id="openPay" {{ ($items->isNotEmpty() && $sum['remaining'] > 0 && ! $selPending) ? '' : 'disabled' }}>
          <span>Take payment</span><b class="num">{{ $m($sum['remaining']) }}</b>
        </button>
        <div class="row3">
          <a class="btn sm" href="{{ route('cashier.index', ['receipt' => $selected->id, 'order' => $selected->id]) }}" {{ $items->isNotEmpty() ? '' : 'aria-disabled="true"' }}>Preview</a>
          <form method="POST" action="{{ route('cashier.act') }}">
            @csrf
            <input type="hidden" name="order_id" value="{{ $selected->id }}">
            <input type="hidden" name="action" value="hold">
            <button class="btn sm amber block" type="submit" {{ ($items->isNotEmpty() && ! $editLocked) ? '' : 'disabled' }}>Hold</button>
          </form>
          <form method="POST" action="{{ route('cashier.act') }}" data-confirm="Cancel this order? This cannot be undone.">
            @csrf
            <input type="hidden" name="order_id" value="{{ $selected->id }}">
            <input type="hidden" name="action" value="cancel">
            <button class="btn sm danger block" type="submit" {{ $editLocked ? 'disabled' : '' }}>Cancel</button>
          </form>
        </div>

      @elseif($selHeld)
        <form method="POST" action="{{ route('cashier.act') }}">
          @csrf
          <input type="hidden" name="order_id" value="{{ $selected->id }}">
          <input type="hidden" name="action" value="resume">
          <button class="btn primary block" type="submit">Resume order</button>
        </form>
        <form method="POST" action="{{ route('cashier.act') }}" data-confirm="Cancel this order? This cannot be undone.">
          @csrf
          <input type="hidden" name="order_id" value="{{ $selected->id }}">
          <input type="hidden" name="action" value="cancel">
          <button class="btn sm danger block" type="submit">Cancel order</button>
        </form>

      @else
        <a class="btn primary block" href="{{ route('cashier.index', ['receipt' => $selected->id, 'order' => $selected->id]) }}">View receipt</a>
      @endif
    </div>
  @endif
  </aside>
</div>
</div>

<div class="mbar">
  <div>
    <small>{{ $receiptOrd ? 'Receipt ' . $receipt['no'] : ($selected ? 'Order #' . $selected->id : 'No order') }}</small>
    <strong class="num">{{ $m($receiptOrd ? $receipt['due'] : ($sum['remaining'] ?: $selDue)) }}</strong>
  </div>
  <button type="button" id="mbarBtn">{{ $receiptOrd ? 'View receipt' : ($selected ? 'View order' : 'Open') }}</button>
</div>

<div class="overlay side" id="salesModal" hidden>
  <div class="dlg" role="dialog" aria-modal="true" aria-label="My sales">
    <div class="dh">
      <div><h3>My sales</h3><p>Today, {{ now()->format('d M Y') }}</p></div>
      <button class="x" type="button" data-close aria-label="Close">×</button>
    </div>
    <div class="stats num">
      <div class="stat big"><span>Total sales · {{ $today['n'] }} orders</span><strong>{{ $today['sales_fmt'] }}</strong></div>
      <div class="stat"><span>Cash</span><strong>{{ $today['cash'] }}</strong></div>
      <div class="stat ok"><span>M-Pesa</span><strong>{{ $today['mpesa'] }}</strong></div>
      <div class="stat"><span>Open / held</span><strong>{{ $openOrders->count() }} / {{ $heldOrders->count() }}</strong></div>
    </div>
    <div class="sl">
      <h4>Recent sales</h4>
      @if($recentPaid->isEmpty())<p class="empty-msg">No paid orders yet.</p>@endif
      @foreach($recentPaid as $rp)
        @php $ml = $rp->payment_method === 'mpesa' ? 'M-Pesa' : ($rp->payment_method === 'split' ? 'Cash + M-Pesa' : 'Cash'); @endphp
        <a class="sale" href="{{ route('cashier.index', ['receipt' => $rp->id, 'order' => $rp->id]) }}">
          <div><strong>#{{ $rp->id }}</strong><small>{{ $ml }} · {{ \Illuminate\Support\Carbon::parse($rp->paid_at)->format('H:i') }}</small></div>
          <div class="a"><strong class="num">{{ $m($rp->total - $rp->discount) }}</strong><small style="color:var(--brand)">View receipt</small></div>
        </a>
      @endforeach
    </div>
  </div>
</div>

{{-- Checkout modal: Cash, M-Pesa and Credit --}}
@if($selIsOpen && $items->isNotEmpty() && $sum['remaining'] > 0 && ! $selPending)
@php
    $checkoutCreditCustomers = collect($creditCustomers ?? []);
@endphp
<div class="overlay" id="payModal" hidden>
  <div class="dlg" role="dialog" aria-modal="true" aria-label="Take payment">
    <div class="dh">
      <div>
        <h3>Take payment</h3>
        <p>Order #{{ $selected->id }}{{ $selected->table_no ? ' · ' . $selected->table_no : '' }}</p>
      </div>
      <button class="x" type="button" data-close aria-label="Close">×</button>
    </div>

    <form id="payForm" class="pay-f" method="POST" action="{{ route('cashier.act') }}" data-remaining="{{ number_format($sum['remaining'], 2, '.', '') }}" data-cur="{{ $cur }}">
      @csrf
      <input type="hidden" name="order_id" value="{{ $selected->id }}">
      <input type="hidden" name="action" value="pay">

      <div class="due">
        <div><small>Balance due</small><strong class="num">{{ $m($sum['remaining']) }}</strong></div>
        <small class="num">of {{ $m($selDue) }}</small>
      </div>

      <div class="segp">
        <label>
          <input type="radio" name="method" value="cash" checked>
          <span>Cash</span>
        </label>
        <label class="mp">
          <input type="radio" name="method" value="mpesa">
          <span>M-Pesa</span>
        </label>
        <label>
          <input type="radio" name="method" value="credit" {{ $checkoutCreditCustomers->isEmpty() ? 'disabled' : '' }}>
          <span>Credit</span>
        </label>
      </div>

      <div data-pane="cash">
        <label class="lbl" for="cashTendered">Cash received from customer</label>
        <input class="input" id="cashTendered" name="cash_tendered" type="number" min="0" step="0.01" inputmode="decimal" value="{{ number_format($sum['remaining'], 2, '.', '') }}">

        <label class="lbl" for="cashApplied" style="margin-top:.6rem">Apply to this order</label>
        <input class="input" id="cashApplied" name="cash_applied" type="number" min="0" step="0.01" inputmode="decimal" value="{{ number_format($sum['remaining'], 2, '.', '') }}">

        <div class="quick">
          @foreach($quick as $amt)
            <button type="button" class="quick-btn" data-amt="{{ number_format($amt, 2, '.', '') }}">
              {{ abs($amt - $sum['remaining']) < 0.005 ? 'Exact' : number_format($amt, 0) }}
            </button>
          @endforeach
        </div>

        <div class="chg ok num" id="chgBox">
          <span id="chgLbl">Change due</span>
          <strong id="chgAmt">{{ $m(0) }}</strong>
        </div>
      </div>

      <div data-pane="mpesa" hidden>
        <label class="lbl" for="phone_number">Customer M-Pesa number</label>
        <input class="input" id="phone_number" name="phone_number" type="tel" inputmode="tel" autocomplete="tel" placeholder="0712345678" maxlength="16">

        <label class="lbl" for="mpesaAmount" style="margin-top:.6rem">Amount to charge (whole shillings)</label>
        <input class="input" id="mpesaAmount" name="mpesa_amount" type="number" min="1" step="1" inputmode="numeric" value="{{ (int) floor($sum['remaining']) }}">

        <p class="hint">The customer gets a prompt on their phone. The order updates when they enter their PIN.</p>
      </div>

      <div data-pane="credit" hidden>
        <label class="lbl" for="creditCustomer">Select customer</label>
        <div class="credit-customer-dropdown" id="creditCustomerDropdown">
          <select class="credit-customer-source" id="creditCustomer" name="customer_id" aria-hidden="true" tabindex="-1">
            <option value="">Choose a customer</option>
            @foreach($checkoutCreditCustomers as $customer)
              <option value="{{ $customer->id }}">
                {{ $customer->name }}{{ $customer->phone ? ' · ' . $customer->phone : '' }}
              </option>
            @endforeach
          </select>

          <button class="credit-customer-trigger" id="creditCustomerTrigger" type="button"
                  aria-haspopup="listbox" aria-expanded="false" aria-controls="creditCustomerMenu">
            <span id="creditCustomerValue">Choose a customer</span>
            <svg class="credit-customer-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true">
              <path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>

          <div class="credit-customer-menu" id="creditCustomerMenu" role="listbox"
               aria-label="Credit customers" tabindex="-1" hidden></div>
        </div>

        <label class="lbl" for="creditDueDate" style="margin-top:.7rem">Repayment due date (optional)</label>
        <input class="input" id="creditDueDate" name="due_date" type="date" min="{{ now()->format('Y-m-d') }}">

        <div class="credit-note" style="margin-top:.7rem">
          The outstanding order balance of
          <strong>{{ $m($sum['remaining']) }}</strong>
          will be added to the selected customer's credit account.
        </div>

        @if($checkoutCreditCustomers->isEmpty())
          <p class="hint">No active credit customers are available. Set up an active credit account before using this payment method.</p>
        @endif
      </div>

      <div class="pay-err" id="payErr" role="alert" hidden></div>

      <label class="check"><input type="checkbox" name="print" value="1" checked> Print receipt when fully paid</label>

      <div class="pf">
        <button class="btn" type="button" data-close>Cancel</button>
        <button class="btn primary" type="submit" id="paySubmit">Confirm payment</button>
      </div>
    </form>
  </div>
</div>
@endif

@if(session('flash'))
  <div class="toast {{ session('flash')['type'] }}" id="toast" role="status">{{ session('flash')['msg'] }}</div>
@endif

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode-generator/1.4.4/qrcode.min.js"></script>
<script>
(function () {
  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const HAS_RECEIPT = {{ $receiptOrd ? 'true' : 'false' }};
  const AUTO_PRINT  = {{ $autoPrint ? 'true' : 'false' }};

  const toast = $('#toast');
  if (toast) setTimeout(() => toast.classList.add('hide'), 6000);

  const on = $('.chip.on'); if (on && on.scrollIntoView) on.scrollIntoView({ inline: 'center', block: 'nearest' });

  const search = $('#search'), tiles = $$('.tile-form'), noMatch = $('#noMatch'), grid = $('#tiles');
  let cat = '';
  function filter() {
    const q = (search ? search.value : '').trim().toLowerCase();
    let shown = 0;
    tiles.forEach(t => {
      const ok = (!cat || t.dataset.cat === cat) && (!q || t.dataset.name.includes(q));
      t.hidden = !ok; if (ok) shown++;
    });
    if (noMatch) noMatch.hidden = shown > 0;
  }
  if (search) search.addEventListener('input', filter);
  $$('.cat').forEach(b => b.addEventListener('click', () => {
    cat = b.dataset.cat;
    $$('.cat').forEach(x => x.classList.toggle('on', x === b));
    filter();
  }));
  function setView(v) {
    if (grid) grid.classList.toggle('list', v === 'list');
    $$('.view button').forEach(b => b.classList.toggle('on', b.dataset.view === v));
    try { localStorage.setItem('pos_view', v); } catch (e) {}
  }
  $$('.view button').forEach(b => b.addEventListener('click', () => setView(b.dataset.view)));
  try { setView(localStorage.getItem('pos_view') || 'grid'); } catch (e) {}

  const mbarBtn = $('#mbarBtn'), ticketClose = $('#ticketClose');
  if (mbarBtn) mbarBtn.addEventListener('click', () => document.body.classList.toggle('sheet'));
  if (ticketClose) ticketClose.addEventListener('click', () => document.body.classList.remove('sheet'));

  const pay = $('#payModal'), openPay = $('#openPay'), sales = $('#salesModal'), openSales = $('#openSales');
  const showPay   = () => { if (pay) { pay.hidden = false; setTimeout(() => { const t = $('#cashTendered'); t && t.focus(); }, 50); } };
  const hidePay   = () => { if (pay) pay.hidden = true; };
  const showSales = () => { if (sales) sales.hidden = false; };
  const hideSales = () => { if (sales) sales.hidden = true; };
  if (openPay) openPay.addEventListener('click', showPay);
  if (openSales) openSales.addEventListener('click', showSales);
  [pay, sales].forEach(m => m && m.addEventListener('click', e => {
    if (e.target === m || e.target.closest('[data-close]')) m.hidden = true;
  }));

  /* Checkout: Cash, M-Pesa and Credit */
  const form = $('#payForm');
  if (form) {
    const R   = parseFloat(form.dataset.remaining);
    const CUR = form.dataset.cur;

    const fmt = n => CUR + ' ' + Number(n).toLocaleString(undefined, {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });

    const tend = $('#cashTendered');
    const appl = $('#cashApplied');
    const chgBox = $('#chgBox');
    const chgLbl = $('#chgLbl');
    const chgAmt = $('#chgAmt');

    const mAmt = $('#mpesaAmount');
    const phone = $('#phone_number');
    const creditCustomer = $('#creditCustomer');
    const creditDueDate = $('#creditDueDate');
    const customerDropdown = $('#creditCustomerDropdown');
    const customerTrigger = $('#creditCustomerTrigger');
    const customerValue = $('#creditCustomerValue');
    const customerMenu = $('#creditCustomerMenu');
    let customerHighlight = -1;

    function closeCustomerDropdown() {
      if (!customerDropdown || !customerTrigger || !customerMenu) return;
      customerDropdown.classList.remove('is-open');
      customerTrigger.setAttribute('aria-expanded', 'false');
      customerMenu.hidden = true;
      customerHighlight = -1;
    }

    function updateCustomerDropdown() {
      if (!creditCustomer || !customerValue || !customerMenu) return;
      const selected = creditCustomer.options[creditCustomer.selectedIndex];
      customerValue.textContent = selected ? selected.textContent.trim() : 'Choose a customer';
      customerMenu.querySelectorAll('.credit-customer-option').forEach(option => {
        const isSelected = option.dataset.value === creditCustomer.value;
        option.classList.toggle('selected', isSelected);
        option.setAttribute('aria-selected', isSelected ? 'true' : 'false');
        const mark = option.querySelector('.credit-customer-check');
        if (mark) mark.hidden = !isSelected;
      });
    }

    function renderCustomerOptions() {
      if (!creditCustomer || !customerMenu) return;
      customerMenu.replaceChildren();
      const options = Array.from(creditCustomer.options).filter(option => option.value !== '');
      if (!options.length) {
        const empty = document.createElement('div');
        empty.className = 'credit-customer-empty';
        empty.textContent = 'No credit customers available';
        customerMenu.appendChild(empty);
        return;
      }
      options.forEach(option => {
        const item = document.createElement('button');
        item.type = 'button';
        item.className = 'credit-customer-option';
        item.dataset.value = option.value;
        item.setAttribute('role', 'option');
        item.setAttribute('aria-selected', 'false');
        const label = document.createElement('span');
        label.textContent = option.textContent.trim();
        const check = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        check.setAttribute('viewBox', '0 0 20 20');
        check.setAttribute('fill', 'none');
        check.setAttribute('aria-hidden', 'true');
        check.classList.add('credit-customer-check');
        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('d', 'm4 10 4 4 8-8');
        path.setAttribute('stroke', 'currentColor');
        path.setAttribute('stroke-width', '2');
        path.setAttribute('stroke-linecap', 'round');
        path.setAttribute('stroke-linejoin', 'round');
        check.appendChild(path);
        check.hidden = true;
        item.append(label, check);
        item.addEventListener('click', () => {
          creditCustomer.value = option.value;
          creditCustomer.dispatchEvent(new Event('change', { bubbles: true }));
          updateCustomerDropdown();
          closeCustomerDropdown();
          clearErr();
          customerTrigger.focus();
        });
        customerMenu.appendChild(item);
      });
      updateCustomerDropdown();
    }

    function openCustomerDropdown() {
      if (!customerDropdown || !customerTrigger || !customerMenu || customerTrigger.disabled) return;
      renderCustomerOptions();
      customerDropdown.classList.add('is-open');
      customerTrigger.setAttribute('aria-expanded', 'true');
      customerMenu.hidden = false;
      const selectedIndex = Array.from(customerMenu.querySelectorAll('.credit-customer-option')).findIndex(option => option.dataset.value === creditCustomer.value);
      customerHighlight = selectedIndex >= 0 ? selectedIndex : 0;
      highlightCustomerOption();
    }

    function highlightCustomerOption() {
      if (!customerMenu) return;
      const options = Array.from(customerMenu.querySelectorAll('.credit-customer-option'));
      options.forEach((option, index) => {
        option.classList.toggle('highlighted', index === customerHighlight);
      });
      if (options[customerHighlight]) options[customerHighlight].scrollIntoView({ block: 'nearest' });
    }

    if (customerTrigger && customerMenu && creditCustomer) {
      renderCustomerOptions();
      customerTrigger.addEventListener('click', () => {
        if (customerMenu.hidden) openCustomerDropdown();
        else closeCustomerDropdown();
      });
      customerTrigger.addEventListener('keydown', event => {
        const options = Array.from(customerMenu.querySelectorAll('.credit-customer-option'));
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
          event.preventDefault();
          if (customerMenu.hidden) openCustomerDropdown();
          else if (options.length) {
            customerHighlight = (customerHighlight + (event.key === 'ArrowDown' ? 1 : -1) + options.length) % options.length;
            highlightCustomerOption();
          }
        } else if ((event.key === 'Enter' || event.key === ' ') && !customerMenu.hidden) {
          event.preventDefault();
          if (options[customerHighlight]) options[customerHighlight].click();
        } else if (event.key === 'Escape') {
          closeCustomerDropdown();
        }
      });
      customerMenu.addEventListener('keydown', event => {
        const options = Array.from(customerMenu.querySelectorAll('.credit-customer-option'));
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
          event.preventDefault();
          customerHighlight = (customerHighlight + (event.key === 'ArrowDown' ? 1 : -1) + options.length) % options.length;
          highlightCustomerOption();
        } else if (event.key === 'Enter' && options[customerHighlight]) {
          event.preventDefault();
          options[customerHighlight].click();
        } else if (event.key === 'Escape') {
          event.preventDefault();
          closeCustomerDropdown();
          customerTrigger.focus();
        }
      });
      document.addEventListener('click', event => {
        if (!customerDropdown.contains(event.target)) closeCustomerDropdown();
      });
      creditCustomer.addEventListener('change', updateCustomerDropdown);
    }

    const errBox = $('#payErr');
    const submit = $('#paySubmit');

    let applTouched = false;

    const method = () =>
      (form.querySelector('input[name="method"]:checked') || {}).value || 'cash';

    const showErr = msg => {
      errBox.textContent = msg;
      errBox.hidden = false;
    };

    const clearErr = () => {
      errBox.hidden = true;
      errBox.textContent = '';
    };

    function cashState() {
      const t = parseFloat(tend.value) || 0;

      if (!applTouched) {
        appl.value = Math.min(t, R).toFixed(2);
      }

      const a = parseFloat(appl.value) || 0;

      if (a >= R - 0.005) {
        chgLbl.textContent = 'Change due';
        chgAmt.textContent = fmt(Math.max(0, t - a));
        chgBox.className = 'chg num ok';
      } else {
        chgLbl.textContent = 'Balance after cash';
        chgAmt.textContent = fmt(Math.max(0, R - a));
        chgBox.className = 'chg num ' + (t > a + 0.005 ? 'short' : '');
      }
    }

    function panes(focus) {
      const m = method();

      $$('[data-pane]', form).forEach(p => {
        p.hidden = p.dataset.pane !== m;
      });

      clearErr();

      if (focus) {
        if (m === 'cash') tend.focus();
        else if (m === 'mpesa') phone.focus();
        else if (m === 'credit' && customerTrigger) customerTrigger.focus();
      }
    }

    tend.addEventListener('input', () => {
      cashState();
      clearErr();
    });

    appl.addEventListener('input', () => {
      applTouched = true;
      cashState();
      clearErr();
    });

    $$('.quick-btn', form).forEach(b => b.addEventListener('click', () => {
      tend.value = Number(b.dataset.amt).toFixed(2);
      applTouched = false;
      cashState();
      tend.focus();
    }));

    $$('input[name="method"]', form).forEach(r => {
      r.addEventListener('change', () => panes(true));
    });

    form.addEventListener('submit', e => {
      clearErr();

      const m = method();

      if (m === 'cash') {
        const t = parseFloat(tend.value) || 0;
        const a = parseFloat(appl.value) || 0;

        if (!(a > 0)) {
          e.preventDefault();
          return showErr('Enter the cash amount.');
        }

        if (a > R + 0.005) {
          e.preventDefault();
          return showErr('Cash is more than the balance due.');
        }

        if (t + 0.005 < a) {
          e.preventDefault();
          return showErr('Cash received is less than the amount applied.');
        }

        if (a < R - 0.005 && t > a + 0.005) {
          e.preventDefault();
          return showErr('Change is only given when cash covers the full balance.');
        }

        if (!confirm('Record cash of ' + fmt(a) + '?')) {
          e.preventDefault();
          return;
        }

      } else if (m === 'mpesa') {
        const raw = phone.value.trim();
        const normalized = raw.replace(/[\s\-()+]/g, '');
        const amount = parseFloat(mAmt.value);

        if (!/^(?:0[17]\d{8}|254[17]\d{8}|[17]\d{8})$/.test(normalized)) {
          e.preventDefault();
          phone.focus();
          return showErr('Enter a valid Kenyan M-Pesa number.');
        }

        if (!Number.isInteger(amount) || amount < 1) {
          e.preventDefault();
          mAmt.focus();
          return showErr('M-Pesa amounts must be whole shillings.');
        }

        if (amount > R + 0.005) {
          e.preventDefault();
          mAmt.focus();
          return showErr('M-Pesa amount is more than the balance due.');
        }

        if (!confirm('Send an M-Pesa prompt to ' + raw + ' for ' + fmt(amount) + '?')) {
          e.preventDefault();
          return;
        }

      } else if (m === 'credit') {
        if (!creditCustomer || !creditCustomer.value) {
          e.preventDefault();
          if (customerTrigger) customerTrigger.focus();
          return showErr('Select a customer for this credit sale.');
        }

        if (creditDueDate && creditDueDate.value) {
          const selectedDate = new Date(creditDueDate.value + 'T00:00:00');
          const today = new Date();
          today.setHours(0, 0, 0, 0);

          if (selectedDate < today) {
            e.preventDefault();
            creditDueDate.focus();
            return showErr('The repayment due date cannot be in the past.');
          }
        }

        if (!confirm(
          'Charge ' + fmt(R) +
          ' to the selected customer’s credit account?'
        )) {
          e.preventDefault();
          return;
        }

      } else {
        e.preventDefault();
        return showErr('Choose a valid payment method.');
      }

      submit.disabled = true;
      submit.textContent = 'Processing...';
    });

    panes(false);
    cashState();
  }

  $$('form[data-confirm]').forEach(f => f.addEventListener('submit', e => {
    if (!confirm(f.dataset.confirm)) e.preventDefault();
  }));

  const C39 = {'0':'nnnwwnwnn','1':'wnnwnnnnw','2':'nnwwnnnnw','3':'wnwwnnnnn','4':'nnnwwnnnw','5':'wnnwwnnnn','6':'nnwwwnnnn','7':'nnnwnnwnw','8':'wnnwnnwnn','9':'nnwwnnwnn','A':'wnnnnwnnw','B':'nnwnnwnnw','C':'wnwnnwnnn','D':'nnnnwwnnw','E':'wnnnwwnnn','F':'nnwnwwnnn','G':'nnnnnwwnw','H':'wnnnnwwnn','I':'nnwnnwwnn','J':'nnnnwwwnn','K':'wnnnnnnww','L':'nnwnnnnww','M':'wnwnnnnwn','N':'nnnnwnnww','O':'wnnnwnnwn','P':'nnwnwnnwn','Q':'nnnnnnwww','R':'wnnnnnwwn','S':'nnwnnnwwn','T':'nnnnwnwwn','U':'wwnnnnnnw','V':'nwwnnnnnw','W':'wwwnnnnnn','X':'nwnnwnnnw','Y':'wwnnwnnnn','Z':'nwwnwnnnn','-':'nwnnnnwnw','*':'nwnnwnwnn'};
  function code39(txt) {
    let x = 0, r = '';
    for (const ch of '*' + txt.toUpperCase() + '*') {
      const p = C39[ch]; if (!p) continue;
      for (let i = 0; i < 9; i++) {
        const w = p[i] === 'w' ? 3 : 1;
        if (i % 2 === 0) r += '<rect x="' + x + '" y="0" width="' + w + '" height="40"/>';
        x += w;
      }
      x += 1;
    }
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + x + ' 40" preserveAspectRatio="none" fill="#000">' + r + '</svg>';
  }
  $$('[data-bc]').forEach(el => {
    try { el.insertAdjacentHTML('afterbegin', code39(el.dataset.bc)); } catch (e) {}
  });

  $$('[data-qr]').forEach(el => {
    try {
      if (typeof qrcode !== 'function') { el.hidden = true; return; }
      const q = qrcode(0, 'M');
      q.addData(el.dataset.qr);
      q.make();
      el.innerHTML = q.createSvgTag({ cellSize: 3, margin: 0 });
    } catch (e) { el.hidden = true; }
  });

  /* Print: a hidden frame holds only the receipt */
  const RC_CSS = @json($rcCss);
  const PAPER  = @json($paper);

  function doPrint() {
    const src = $('#rcPaper');
    if (!src) return;

    const old = $('#printFrame');
    if (old) old.remove();

    const f = document.createElement('iframe');
    f.id = 'printFrame';
    f.setAttribute('aria-hidden', 'true');
    f.title = 'Receipt';
    f.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden';
    document.body.appendChild(f);

    const d = f.contentDocument;
    d.open();
    d.write('<!doctype html><html><head><meta charset="utf-8"><title>Receipt</title><style>' + RC_CSS +
      '@page{margin:0;size:' + PAPER + 'mm auto}html,body{margin:0;padding:0;background:#fff}' +
      '.rc{margin:0;box-shadow:none;max-width:none;-webkit-print-color-adjust:exact;print-color-adjust:exact}' +
      '</style></head><body>' + src.outerHTML + '</body></html>');
    d.close();

    let returned = false;

    function returnToCashier() {
      if (returned) return;
      returned = true;
      window.location.replace(@json(route('cashier.index')));
    }

    f.contentWindow.onafterprint = returnToCashier;

    setTimeout(() => {
      try {
        f.contentWindow.focus();
        f.contentWindow.print();
        f.contentWindow.addEventListener('afterprint', returnToCashier, { once: true });
      } catch (e) {
        try {
          window.focus();
          window.print();
        } catch (err) {
          console.error('Receipt printing failed:', err);
        }
      }
    }, 250);
  }

  const printBtn = $('#printBtn');
  if (printBtn) printBtn.addEventListener('click', doPrint);
  if (AUTO_PRINT && HAS_RECEIPT) window.addEventListener('load', () => setTimeout(doPrint, 400));

  const params = new URLSearchParams(location.search);
  if (params.has('print')) {
    params.delete('print');
    const qs = params.toString();
    history.replaceState({}, '', location.pathname + (qs ? '?' + qs : ''));
  }

  /* Keyboard shortcuts */
  document.addEventListener('keydown', e => {
    const key = e.key.toLowerCase();
    const typing = /INPUT|TEXTAREA|SELECT/.test((document.activeElement || {}).tagName || '');

    const focusSearch = () => {
      if (search) {
        search.focus();
        search.select();
      }
    };

    const submitAction = action => {
      const field = document.querySelector('form input[name="action"][value="' + action + '"]');
      if (field && field.form) field.form.requestSubmit();
    };

    const selectPayment = value => {
      if (!pay || pay.hidden) return;
      const radio = $('#payForm input[name="method"][value="' + value + '"]');
      if (radio && !radio.disabled) {
        radio.checked = true;
        radio.dispatchEvent(new Event('change', { bubbles: true }));
      }
    };

    const submitPay = () => {
      const pf = $('#payForm');
      if (pf) pf.requestSubmit();
    };

    if (e.key === 'Escape') {
      if (pay && !pay.hidden) {
        e.preventDefault();
        hidePay();
        return;
      }
      if (sales && !sales.hidden) {
        e.preventDefault();
        hideSales();
        return;
      }
      const rc = $('#rcStage');
      if (rc) {
        e.preventDefault();
        location.href = rc.dataset.close;
        return;
      }
      document.body.classList.remove('sheet');
      return;
    }

    if (e.ctrlKey && !e.shiftKey && !e.altKey && key === '/') {
      e.preventDefault();
      alert(
        'CASHIER KEYBOARD SHORTCUTS\n\n' +
        'F2 - Search products\n' +
        'F3 - Barcode / product-code search\n' +
        'F4 - Hold current sale\n' +
        'F5 - View held sales\n' +
        'F8 - Open checkout\n' +
        'F9 - Complete payment\n' +
        'Ctrl + N - Start new order\n' +
        'Ctrl + P - Print receipt\n' +
        'Ctrl + Shift + C - Select Cash\n' +
        'Ctrl + Shift + M - Select M-Pesa\n' +
        'Ctrl + Shift + R - Select Credit\n' +
        'Ctrl + / - Show shortcuts\n' +
        'Esc - Close active modal'
      );
      return;
    }

    if (e.ctrlKey && e.shiftKey && !e.altKey) {
      if (key === 'c') {
        e.preventDefault();
        selectPayment('cash');
      } else if (key === 'm') {
        e.preventDefault();
        selectPayment('mpesa');
      } else if (key === 'r') {
        e.preventDefault();
        selectPayment('credit');
      }
      return;
    }

    if (e.ctrlKey && !e.shiftKey && !e.altKey && key === 'n') {
      e.preventDefault();
      submitAction('new');
      return;
    }

    if (e.ctrlKey && !e.shiftKey && !e.altKey && key === 'p') {
      if (HAS_RECEIPT) {
        e.preventDefault();
        doPrint();
      }
      return;
    }

    if (e.ctrlKey && !e.shiftKey && !e.altKey && key === 'enter') {
      if (pay && !pay.hidden) {
        e.preventDefault();
        submitPay();
      }
      return;
    }

    if (typing || e.ctrlKey || e.metaKey || e.altKey) return;

    if (e.key === 'F2' || e.key === 'F3') {
      e.preventDefault();
      focusSearch();
    } else if (e.key === 'F4') {
      e.preventDefault();
      submitAction('hold');
    } else if (e.key === 'F5') {
      e.preventDefault();
      showSales();
    } else if (e.key === 'F8') {
      e.preventDefault();
      if (openPay && !openPay.disabled) showPay();
    } else if (e.key === 'F9') {
      e.preventDefault();
      if (pay && !pay.hidden) submitPay();
    }
  });
})();
</script>

@if($selPending)
<script>
(function () {
  const orderId  = {{ (int) $selectedId }};
  const maxTries = 100;
  let tries = 0;

  const timer = setInterval(async () => {
    tries++;

    try {
      const r = await fetch('{{ route('cashier.payment-status') }}?order=' + orderId + '&_=' + Date.now(), {
        credentials: 'same-origin',
        cache: 'no-store',
        headers: { Accept: 'application/json', 'ngrok-skip-browser-warning': '1' }
      });

      const type = r.headers.get('content-type') || '';

      if (r.ok && type.includes('application/json')) {
        const s = await r.json();

        if (s.done) {
          clearInterval(timer);
          location.replace('{{ route('cashier.index') }}?order=' + orderId + (s.order_status === 'paid' ? '&receipt=' + orderId : ''));
          return;
        }
      }
    } catch (e) {}

    if (tries >= maxTries) {
      clearInterval(timer);
      const box = document.getElementById('payWait');
      if (box) box.innerHTML = '<strong>Still waiting for the customer</strong>Reload this page in a moment to check again.';
    }
  }, 3000);
})();
</script>
@endif

</body>
</html>
