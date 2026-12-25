@props(['count' => 1])

<div>
    @for ($i = 0; $i < $count; $i++)
        <div class="tx" style="background:var(--cream);">
            <div class="tx-cat-icon" style="background:var(--card);"></div>
            <div class="tx-info">
                <div class="tx-desc" style="background:var(--fill);height:14px;width:70%;border-radius:0;"></div>
                <div class="tx-meta" style="margin-top:6px;">
                    <span style="background:var(--fill);height:10px;width:80px;display:inline-block;"></span>
                </div>
            </div>
            <div class="tx-amt" style="background:var(--fill);height:14px;width:70px;"></div>
        </div>
    @endfor
</div>
