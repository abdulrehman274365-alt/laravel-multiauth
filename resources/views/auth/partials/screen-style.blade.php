<style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        min-height: 100vh;
        font-family: "Segoe UI", system-ui, sans-serif;
        color: #0f172a;
        background:
            radial-gradient(900px 480px at 50% -10%, rgba(148, 163, 184, 0.28), transparent 60%),
            #0f172a;
    }

    .auth-screen {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 32px 16px;
    }

    .auth-card {
        width: min(440px, 100%);
        background: #fff;
        border-radius: 20px;
        padding: 32px 28px 24px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35);
    }

    .auth-brand {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-bottom: 18px;
    }

    .auth-mark {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        background: #0f172a;
        font-size: 16px;
    }

    .auth-brand span {
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #334155;
    }

    .auth-card h1 {
        margin: 0;
        text-align: center;
        font-size: 24px;
        font-weight: 600;
    }

    .auth-lead {
        margin: 8px 0 22px;
        text-align: center;
        color: #64748b;
        font-size: 14px;
    }

    .auth-status {
        margin-bottom: 16px;
        padding: 10px 12px;
        border-radius: 10px;
        background: #dcfce7;
        color: #166534;
        font-size: 13px;
    }

    .auth-label {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    .auth-group {
        margin-bottom: 14px;
    }

    .auth-field {
        position: relative;
    }

    .auth-field > i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .auth-field input {
        width: 100%;
        height: 48px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0 16px 0 42px;
        font-size: 15px;
        outline: none;
        background: #f8fafc;
    }

    .auth-field.has-toggle input {
        padding-right: 46px;
    }

    .auth-field input:focus {
        border-color: #94a3b8;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(148, 163, 184, 0.18);
    }

    .auth-field input.is-invalid {
        border-color: #dc3545;
        background: #fff;
    }

    .auth-toggle {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        width: 34px;
        height: 34px;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #64748b;
    }

    .auth-error {
        display: block;
        margin-top: 6px;
        color: #dc3545;
        font-size: 13px;
        font-weight: 600;
    }

    .auth-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 4px 0 16px;
        font-size: 13px;
    }

    .auth-row label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        color: #334155;
    }

    .auth-row a,
    .auth-switch a {
        color: #0f172a;
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .auth-submit {
        width: 100%;
        height: 48px;
        border: 0;
        border-radius: 12px;
        background: #0f172a;
        color: #fff;
        font-weight: 600;
    }

    .auth-submit:hover {
        background: #1e293b;
    }

    .auth-switch {
        margin: 18px 0 0;
        text-align: center;
        color: #64748b;
        font-size: 13px;
    }

    .auth-year {
        margin-top: 22px;
        color: #64748b;
        font-size: 12px;
    }
</style>
