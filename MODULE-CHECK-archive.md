# XOOPS 模組修補追蹤（封存紀錄）

### 2026-12-15｜修正 MC-018、MC-028
- 檢查範圍：`class/Tools.php` `filter()`、三個 `store()`、`Tad_form_main::copy()`
- 新發現：無（ofsn=1 題目選項顯示 `\&quot;` 為修正前存入的舊資料）
- 已修正：MC-018（`class/Tools.php`、`class/Tad_form_main.php`、`class/Tad_form_col.php`、`class/Tad_form_fill.php`）、MC-028（`class/Tad_form_main.php`）
- 已驗證：php -l 8.3／8.5 通過；管理員瀏覽器實測建立表單（ofsn=5）、新增題目、複製 ofsn=1 與 ofsn=5（產生 ofsn=6、7）、填報 ofsn=5，逐項查資料庫皆為原始值
- 重新開啟：無
- 未執行的驗證與原因：未提供舊資料修復（無法區分使用者原本輸入的反斜線）；XOOPS 2.5.x 未實測
- 建議接手順序：請使用者決定是否修復舊資料；MC-021、MC-023～MC-027
### 2026-12-15｜開 4.1 版並修正 MC-022
- 檢查範圍：`manager.php` 狀態切換與複製、`op_tad_form_main_manager.tpl`、`op_tad_form_col_index.tpl`
- 新發現：MC-028（複製表單標題被跳脫，既有問題）
- 已修正：MC-022（`manager.php`、`class/Tad_form_main.php`、`class/Tad_form_col.php`、兩個樣板）；MC-017 的 README 部分（`README` 新增 4.1 尚未釋出、`xoops_version.php` 版本 4.1）
- 已驗證：php -l 8.3／8.5 通過；檔案皆為 CRLF；MC-022 以管理員在瀏覽器實測，逐步查資料庫：啟用切換、複製、必填、公開四項皆為 GET 不變、無 Token 不變、有 Token 生效（複製產生 ofsn=4 與 3 個題目），他表單 ofsn 無法改題目，點按鈕操作正常
- 重新開啟：無
- 未執行的驗證與原因：XOOPS 2.5.x 未實測（本機僅 2.7.4）；後台更新模組至 4.1 由使用者執行
- 建議接手順序：後台更新模組至 4.1；請使用者決定 MC-018／MC-028；建第二個具發布權限帳號實測 MC-008、MC-011、MC-013

### 2026-12-15｜全模組首次稽核（資安、PHP 8.3～8.5、Smarty、Bootstrap 5、無障礙）

- 新發現：MC-001～MC-027
- 已修正：MC-001～MC-017（`index.php`、`manager.php`、`excel.php`、`save_sort.php`、`xoops_version.php`、`blocks/tad_one_form.php`、`class/Tools.php`、`class/Tad_form_main.php`、`class/Tad_form_col.php`、`class/Tad_form_fill.php`、`class/Tad_form_value.php`、`templates/op_tad_form_fill_index.tpl`、`op_tad_form_fill_show.tpl`、`op_tad_form_fill_create.tpl`、`op_tad_form_fill_mail.tpl`、`op_tad_form_col_index.tpl`、`op_tad_form_col_create.tpl`、`op_tad_form_main_create.tpl`）
- 已驗證：PHP 8.3.36／8.4.27／8.5.12 `php -l` 全部通過；XOOPS 2.7.4（Smarty 由核心載入）以站長與訪客實測，資料庫 `ic`（`xx_` 前綴）核對：MC-001～MC-007、MC-009、MC-010、MC-016 已驗證；Apache 實際執行 PHP 8.3.36，8.4／8.5 僅 lint；頁面載入 jQuery 4.0.0、Bootstrap 5.3.8；資料庫設定帳號為 root（非唯讀），僅執行 SELECT／SHOW／EXPLAIN
- 重新開啟：無
- 未執行的驗證與原因：無第二位具發布權限的帳號，未測「登入的非擁有者」情境（MC-011、MC-013）；未開啟模組快取（MC-014）；send_now 無前端呼叫（MC-012）；測試資料（ofsn=1 與 2 筆填報）留在本機資料庫供人工檢查
- 建議接手順序：修 MC-022；建第二個具發布權限帳號實測 MC-008、MC-011、MC-013；請使用者決定 MC-012、MC-017（README）、MC-018、MC-021、MC-023～MC-027
