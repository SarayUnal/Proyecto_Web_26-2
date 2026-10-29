<style>
    :root {
        --sige-wine: #781d2b;
        --sige-wine-dark: #50121c;
        --sige-red: #c62828;
        --sige-black: #191719;
        --sige-gray: #6b6668;
        --sige-light: #f7f5f5;
    }

    body.roles-page {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        background: var(--sige-light);
        color: var(--sige-black);
        font-family: Arial, Helvetica, sans-serif;
    }

    .roles-header {
        background: var(--sige-black);
        border-bottom: 5px solid var(--sige-wine);
        color: #fff;
    }

    .roles-header__content {
        min-height: 92px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding-top: 1rem;
        padding-bottom: 1rem;
    }

    .roles-brand {
        display: flex;
        flex-direction: column;
        color: #fff;
        text-decoration: none;
    }

    .roles-brand__name {
        color: #fff;
        font-size: 1.8rem;
        font-weight: 800;
        letter-spacing: .12em;
        line-height: 1.1;
    }

    .roles-brand__subtitle {
        margin-top: .3rem;
        color: #e7dfe1;
        font-size: .82rem;
    }

    .roles-header__link {
        padding: .55rem .9rem;
        border: 1px solid rgba(255, 255, 255, .55);
        border-radius: .35rem;
        color: #fff;
        font-size: .9rem;
        text-decoration: none;
        transition: background-color .2s ease, border-color .2s ease;
    }

    .roles-header__link:hover {
        border-color: #fff;
        background: var(--sige-wine);
        color: #fff;
    }

    .roles-main {
        flex: 1;
        width: 100%;
    }

    .roles-title {
        color: var(--sige-wine-dark);
        font-weight: 750;
    }

    .roles-card {
        overflow: hidden;
        border: 1px solid #e8e1e3;
        border-radius: .75rem;
        background: #fff;
        box-shadow: 0 .5rem 1.5rem rgba(25, 23, 25, .08);
    }

    .roles-table thead th {
        padding-top: 1rem;
        padding-bottom: 1rem;
        border-bottom: 0;
        background: var(--sige-wine);
        color: #fff;
        font-size: .88rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .roles-table tbody td {
        padding-top: .9rem;
        padding-bottom: .9rem;
    }

    .roles-badge {
        padding: .45rem .7rem;
        border: 1px solid #e7cbd0;
        border-radius: 2rem;
        background: #f8edef;
        color: var(--sige-wine-dark);
        font-weight: 600;
    }

    .btn-sige {
        border-color: var(--sige-wine);
        background: var(--sige-wine);
        color: #fff;
        font-weight: 600;
    }

    .btn-sige:hover,
    .btn-sige:focus {
        border-color: var(--sige-wine-dark);
        background: var(--sige-wine-dark);
        color: #fff;
    }

    .btn-sige-outline {
        border: 1px solid var(--sige-wine);
        color: var(--sige-wine);
        font-weight: 600;
    }

    .btn-sige-outline:hover,
    .btn-sige-outline:focus {
        background: var(--sige-wine);
        color: #fff;
    }

    .roles-form-label {
        color: var(--sige-black);
        font-weight: 650;
    }

    .roles-form-control:focus {
        border-color: var(--sige-wine);
        box-shadow: 0 0 0 .2rem rgba(120, 29, 43, .16);
    }

    #footer {
        margin-top: 3rem;
        padding: 2.5rem 0 1rem;
        background: var(--sige-black);
        color: #f5eff0;
    }

    #footer .footer-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 2rem;
    }

    #footer h5 {
        margin-bottom: .8rem;
        color: #fff;
        font-size: 1rem;
        font-weight: 700;
    }

    #footer p {
        color: #d7ced0;
        font-size: .9rem;
        line-height: 1.6;
    }

    #footer .footer-divider {
        border-color: rgba(255, 255, 255, .2);
    }

    #footer .footer-copyright {
        color: #d7ced0;
        font-size: .85rem;
    }

    @media (max-width: 576px) {
        .roles-header__content {
            align-items: flex-start;
            flex-direction: column;
        }

        #footer .footer-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
    }
</style>
