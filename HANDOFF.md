# 工作交接

## 目標
- 依 xoops-module-check 稽核 tad_form 模組，逐項修正 `MODULE-CHECK.md` 列出的問題（版本 4.1 尚未釋出）。

## 已完成
- 修正並實測（XOOPS 2.7.4、PHP 8.3 執行、8.3／8.5 lint、逐項查資料庫）19 項，已移入 `MODULE-CHECK.md` 的「已結案摘要」。
- 已 commit：61b8716、c690973、8457979、9cec3f6；tadtools 另有 47866a44（TadUpFiles 刪檔修正）。皆未 push。
- 後台已更新模組至 4.1，新索引已建立。
- `MODULE-CHECK.md` 已精簡，舊紀錄在 `MODULE-CHECK-archive.md`（兩檔皆被 `.gitignore` 的 `*.md` 排除，不在 Git，改錯無法還原）。

## 下一步（照優先順序）
1. `MODULE-CHECK.md` → MC-017 可結案（後台更新頁已顯示 4.1.0-Stable），待使用者同意後改狀態。
2. 建第二個「有 tad_form_post 權限但非擁有者」的會員帳號，實測 MC-008、MC-011、MC-013，以及 MC-024 的「填報者本人／非擁有者」下載情境。
3. 請使用者決定：MC-012（`send_now` 無前端呼叫，是否移除）、MC-019（結果頁 N×M 查詢，屬重構）、MC-020（舊版 class、404 圖片、舊 xlsx）、MC-029（tadtools 下載暫存檔可直接存取）。
4. 未列號的既有錯誤：`class/Update.php` `go_update_size()` 在命名空間內 `new Exception` 未加 `\`，且用到未定義的 `$mysqli`，尚未告知是否要修。
5. 舊資料：修正前多存反斜線的值（如 ofsn=1 選項、ofsn=3 標題）未修復，使用者尚未決定。
6. 釋出前：XOOPS 2.5.x 與 Smarty 3/4 從未實測；樣板仍有 `data-toggle`、`pull-right` 等舊 class（依規範只提醒）。

## 已做的決策
- 參數綁定的 `store()` 改用 `Tools::filter()` 新增的 `bind` 模式（同 write 但不先 escape）；`update()` 與 `Tad_form_value::store()` 仍是字串組 SQL，維持 `write`。
- 附件刪除改以 files_sn 逐筆刪；tadtools 的修正經使用者同意。
- 驗證碼改文字算術題（使用者選擇），答案存 session、一次作廢；`mkpic.php` 保留供舊頁面相容。
- Smarty：`sprintf`（XOOPS 有註冊）、`nl2br`（內建）保留；`in_array` 改由 PHP 端算 `allow_guest`。
- `.gitignore` 的修改屬使用者，之後由使用者自行 commit（39e4010）。

## 試過但行不通的方法
- 用 Node fetch 程式登入測試站 → 被導回登入頁；改在 ego-browser 內以管理員登入後操作。
- PowerShell 以 `-split "`r`n"` 改寫 `MODULE-CHECK.md` → 檔案混有 LF 時 IndexOf 回 -1，負索引覆寫最後一段；改用 Python 或 Edit 工具。
- SweetAlert2 刪除按鈕的 Token 在 JS 物件內（`'XOOPS_TOKEN_REQUEST': '...'`），不在網址。

## 長期有效的知識
- 測試資料庫 `ic`、前綴 `xx_`；mysql CLI 以 `--defaults-extra-file`（全域 xoops-module-check 設定）連線。
- 測試資料留在本機：表單 ofsn 1、3、4、6、7（7 有選項題與填報），`uploads/tad_form/3` 有舊的孤兒檔案；使用者說測試資料不用刪。
