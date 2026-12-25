<!-- Confirm Modal - Global -->
<div id="confirm-modal" style="
    display:none;
    position:fixed;inset:0;z-index:9999;
    background:rgba(17,16,16,.55);
    backdrop-filter:blur(2px);
    align-items:flex-end;
    justify-content:center;
">
    <div style="
        width:100%;max-width:430px;
        background:var(--paper,#FFFDF7);
        border-top:3px solid var(--line);
        box-shadow:0 -8px 32px rgba(17,16,16,.15);
        padding:28px 20px 32px;
        transform:translateY(100%);
        transition:transform .25s cubic-bezier(.34,1.26,.64,1);
    " id="confirm-modal-inner">
        <div style="
            font-family:'DM Mono',monospace;
            font-size:11px;letter-spacing:1px;
            color:var(--muted);margin-bottom:8px;
        ">// KONFIRMASI</div>
        <div id="confirm-modal-title" style="
            font-family:'Syne',sans-serif;
            font-size:22px;font-weight:800;
            color:var(--text);
            line-height:1.15;margin-bottom:10px;
        ">Yakin?</div>
        <div id="confirm-modal-message" style="
            font-family:'DM Mono',monospace;
            font-size:12px;color:var(--muted);
            line-height:1.6;margin-bottom:24px;
        "></div>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <button id="confirm-modal-ok" style="
                font-family:'DM Mono',monospace;font-size:11px;
                font-weight:500;letter-spacing:1px;text-transform:uppercase;
                padding:14px 20px;border:2.5px solid var(--line);
                background:var(--ink,#111010);color:var(--on-dark);
                cursor:pointer;box-shadow:4px 4px 0 rgba(17,16,16,.15);
                transition:transform .1s,box-shadow .1s;width:100%;
            ">
                HAPUS
            </button>
            <button id="confirm-modal-cancel" style="
                font-family:'DM Mono',monospace;font-size:11px;
                font-weight:500;letter-spacing:1px;text-transform:uppercase;
                padding:14px 20px;border:2.5px solid var(--line);
                background:var(--paper,#FFFDF7);color:var(--text);
                cursor:pointer;box-shadow:4px 4px 0 rgba(17,16,16,.1);
                transition:transform .1s,box-shadow .1s;width:100%;
            ">
                BATAL
            </button>
        </div>
    </div>
</div>
