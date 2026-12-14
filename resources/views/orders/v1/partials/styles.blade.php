<style>
    .it-page-title { font-weight: 700; letter-spacing: -.01em; }
    .it-page-sub { color: var(--bs-secondary-color); font-size: .875rem; }
    .it-workspace {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 2px 10px; border-radius: 999px;
        background: var(--bs-tertiary-bg); border: 1px solid var(--bs-border-color);
        font-size: .78rem; font-weight: 600;
    }
    .it-panel {
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 14px; overflow: hidden;
    }
    .it-panel-body { padding: 16px 18px 8px; }
    .it-table { margin-bottom: 0; }
    .it-table thead th {
        background: var(--bs-tertiary-bg); color: var(--bs-secondary-color);
        font-size: .78rem; font-weight: 600; white-space: nowrap;
        border-bottom: 1px solid var(--bs-border-color); padding: 11px 14px;
    }
    .it-table tbody td { padding: 13px 14px; border-color: var(--bs-border-color); vertical-align: middle; }
    .it-pill {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 3px 10px; border-radius: 999px; font-size: .76rem; font-weight: 600;
    }
    .it-pill.is-paid { background: rgba(var(--bs-success-rgb), .12); color: var(--bs-success); }
    .it-pill.is-partial { background: rgba(var(--bs-warning-rgb), .18); color: var(--bs-warning-text-emphasis, #997404); }
    .it-pill.is-unpaid { background: var(--bs-tertiary-bg); color: var(--bs-secondary-color); }
    .it-act {
        width: 34px; height: 34px; border-radius: 9px; padding: 0;
        display: inline-grid; place-items: center;
        border: 1px solid transparent; background: transparent;
        color: var(--bs-secondary-color); text-decoration: none;
    }
    .it-act:hover { background: var(--bs-tertiary-bg); color: var(--bs-emphasis-color); }
    .ord-steps { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
    .ord-step {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 6px 10px; border-radius: 999px;
        border: 1px solid var(--bs-border-color); background: var(--bs-body-bg);
        color: var(--bs-secondary-color); font-size: .82rem; font-weight: 600;
    }
    .ord-step b {
        width: 22px; height: 22px; border-radius: 50%;
        display: grid; place-items: center; font-size: .75rem;
        background: var(--bs-tertiary-bg); color: inherit;
    }
    .ord-step.is-current { border-color: var(--bs-primary); color: var(--bs-primary); }
    .ord-step.is-current b { background: var(--bs-primary); color: #fff; }
    .ord-step.is-done { color: var(--bs-success); }
    .ord-card {
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 14px; padding: 18px;
    }
    .ord-match {
        width: 100%; text-align: left; border: 1px solid var(--bs-border-color);
        background: var(--bs-body-bg); border-radius: 10px; padding: 8px 10px; margin-bottom: 6px;
    }
    .ord-match.is-picked { border-color: var(--bs-primary); }
    .ord-item-row {
        display: grid; grid-template-columns: minmax(0, 1fr) auto 36px;
        gap: 8px; align-items: center; width: 100%;
        border: 1px solid var(--bs-primary); border-radius: 10px;
        padding: 8px 10px; margin-bottom: 6px; background: var(--bs-body-bg);
    }
    .ord-item-row.is-over { border-color: var(--bs-danger); }
    .ord-qty {
        display: flex; align-items: center; gap: 6px; margin: 0;
        font-size: .84rem; color: var(--bs-secondary-color); white-space: nowrap;
    }
    .ord-qty input { width: 110px; }
    .ord-item-name {
        min-width: 0; border: 0; background: transparent; text-align: left; padding: 0;
    }
    .ord-readonly {
        background: var(--bs-tertiary-bg); border-radius: 10px; padding: 12px 14px;
    }
    .ord-receipt {
        max-width: 440px; margin: 0 auto;
        background: var(--bs-body-bg); color: var(--bs-body-color);
        border: 1px dashed var(--bs-border-color); border-radius: 16px;
        padding: 22px 20px 18px;
        box-shadow: 0 10px 30px rgba(var(--bs-body-color-rgb), .05);
    }
    .ord-receipt-brand {
        text-align: center; letter-spacing: .14em; text-transform: uppercase;
        font-size: .72rem; font-weight: 700; color: var(--bs-secondary-color);
    }
    .ord-receipt-no { text-align: center; font-size: 1.35rem; font-weight: 700; margin-top: 4px; }
    .ord-receipt-meta, .ord-muted { color: var(--bs-secondary-color); font-size: .84rem; }
    .ord-receipt-meta { text-align: center; }
    .ord-receipt-rule { border-top: 1px dashed var(--bs-border-color); margin: 12px 0; }
    .ord-kicker {
        font-size: .72rem; font-weight: 700; letter-spacing: .08em;
        text-transform: uppercase; color: var(--bs-secondary-color); margin-bottom: 4px;
    }
    .ord-strong { font-weight: 650; }
    .ord-line { display: flex; justify-content: space-between; gap: 12px; margin-top: 8px; }
    .ord-status {
        display: inline-flex; margin-top: 10px; padding: 4px 10px; border-radius: 999px;
        font-size: .78rem; font-weight: 700;
    }
    .ord-status.is-paid { background: rgba(var(--bs-success-rgb), .12); color: var(--bs-success); }
    .ord-status.is-partial { background: rgba(var(--bs-warning-rgb), .18); color: var(--bs-warning-text-emphasis, #997404); }
    .ord-status.is-unpaid { background: var(--bs-tertiary-bg); color: var(--bs-secondary-color); }
    .ord-success {
        text-align: center; padding: 28px 16px 8px;
    }
    .ord-success-mark {
        width: 64px; height: 64px; margin: 0 auto 12px; border-radius: 50%;
        display: grid; place-items: center; font-size: 1.6rem;
        background: rgba(var(--bs-success-rgb), .12); color: var(--bs-success);
    }
</style>
