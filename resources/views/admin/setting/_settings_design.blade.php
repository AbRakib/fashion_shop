<style>
.store-settings-page { padding: 0; }
.store-settings-page > .card-body { padding: 28px 32px 32px; }
.store-settings-page .header-title { color: #101016; font-size: 18px; font-weight: 700; letter-spacing: -.5px; }
.store-settings-page .settings-description { color: #747b88; font-size: 13px; margin-bottom: 28px; }
.store-settings-toolbar { display: flex; flex-wrap: wrap; gap: 14px; align-items: center; justify-content: space-between; margin-bottom: 22px; }
.store-settings-search { position: relative; width: 320px; max-width: 100%; }
.store-settings-search i, .store-settings-search svg { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #8998aa; pointer-events: none; }
.store-settings-search input, .store-settings-modal .form-control { min-height: 44px; border: 1px solid #c7d1dd; border-radius: 8px; color: #263449; box-shadow: none; }
.store-settings-search input { padding-left: 38px; }
.store-settings-search input:focus, .store-settings-modal .form-control:focus { border-color: #8441df; box-shadow: 0 0 0 3px rgba(132,65,223,.12); }
.store-settings-table { width: 100%; min-width: 650px; border-collapse: collapse; font-size: 13px; }
.store-settings-table th { padding: 13px 14px; background: #f7f5fa; color: #263449; font-weight: 600; }
.store-settings-table th:first-child { border-radius: 8px 0 0 8px; }.store-settings-table th:last-child { border-radius: 0 8px 8px 0; }
.store-settings-table td { padding: 14px; border-bottom: 1px solid #eeeef2; color: #263449; vertical-align: middle; }
.store-settings-status { display: inline-block; padding: 5px 10px; border-radius: 20px; background: #e2f5e7; color: #168039; font-size: 12px; font-weight: 600; }
.store-settings-status.inactive { background: #fff0e2; color: #a95a00; }
.store-settings-action { width: 34px; height: 34px; border: 1px solid #e6def2; border-radius: 8px; background: #fff; color: #7440bd; }
.store-settings-action.delete { background: #fde9ed; border-color: #fde4e8; color: #d52d49; }
.store-settings-footer { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding-top: 18px; color: #747b88; font-size: 13px; }
.store-settings-pages { display: flex; align-items: center; gap: 8px; }.store-settings-pages button { width: 34px; height: 34px; border: 1px solid #e5def1; background: #fff; border-radius: 7px; color: #302052; }.store-settings-pages button:disabled { opacity: .45; }
.store-settings-empty { text-align: center; padding: 40px 15px !important; color: #8998aa !important; }
.store-settings-modal .modal-content { border: 0; border-radius: 16px; }.store-settings-modal .modal-header, .store-settings-modal .modal-body { padding: 22px 26px; }.store-settings-modal .modal-title { color: #101016; font-weight: 700; }.store-settings-modal .form-label { color: #263449; font-size: 13px; font-weight: 600; }
.shipping-details-label { display: block; margin-bottom: 10px; color: #263449; font-size: 13px; font-weight: 600; }.store-settings-page .note-editor { border: 1px solid #c7d1dd; border-radius: 8px; overflow: hidden; }.store-settings-page .note-editor:focus-within { border-color: #8441df; box-shadow: 0 0 0 3px rgba(132,65,223,.12); }
@media (max-width: 575.98px) { .store-settings-page > .card-body { padding: 24px 20px; }.store-settings-search { width: 100%; } }
</style>
