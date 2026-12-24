# 工作交接

## 目標
- 依 xoops-module-check 稽核並修正 tad_form 模組，釋出新版。4.1（2026-12-15）與 4.2（2026-12-24）都已釋出。

## 已完成
- 4.2 已於 2026-12-24 上架 campus-xoops.tn.edu.tw（module_sn=9），模組頁的版本、檔名與更新項目皆已核對；需要 TadTools 4.1.3（網站標示 4.13），也已上架。
- 釋出檔：`C:\Users\tad\tn\release2511\modules\tad_form_4.2_20261224.zip`；釋出 commit 為 a750ce3。
- 稽核問題除 MC-014、MC-015 外都已結案，見 `MODULE-CHECK.md`。

## 下一步（照優先順序）
1. `MODULE-CHECK.md` → 實測 MC-014（開啟模組快取後，個人填報頁不可被快取）與 MC-015（無填報資料、未送群組等情境），通過後結案。
2. 4.2 的附件改用 TadFiles，但 `MODULE-CHECK.md` 沒有這次改寫的驗證紀錄；MC-024、MC-025、MC-029 是改寫前驗證的，建議重測附件上傳、下載權限、刪除，以及通知信連結。
3. `AGENTS.md` 的「邊界」仍寫 `min_php = 5.4`、`min_xoops = '2.5.10'`，實際已是 8.3／2.5.11，待使用者同意後更新。
4. XOOPS 2.5.x 與 Smarty 3／4 沒有環境，從未實測。

## 已做的決策
- 修正前多存反斜線的舊資料（如 ofsn=1 選項、ofsn=3 標題）不自動批次修改（使用者決定）。
- 參數綁定的 `store()` 用 `Tools::filter()` 的 `bind` 模式（同 write 但不跳脫）；仍以字串組 SQL 的地方維持 `write`，兩者混用會多存反斜線。
- 驗證碼改文字算術題（使用者選擇），答案存 session、一次作廢；`mkpic.php` 保留供舊頁面相容。
- Smarty：`sprintf`（XOOPS 有註冊）、`nl2br`（內建）保留。
- 結果頁的 `data-toggle="table"` 是 Bootstrap-Table 的正常用法，不是 Bootstrap 4 舊寫法，不要改。

## 試過但行不通的方法
- 用 Node fetch 程式登入測試站 → 被導回登入頁；改在 ego-browser 內登入後操作。
- PowerShell 以 `-split "`r`n"` 改寫 `MODULE-CHECK.md` → 檔案混有 LF，覆寫掉最後一段；改用 Python 或 Edit 工具。
- ego-browser 開釋出網站首頁時，`goto()` 會等 load 逾時 → 頁面其實已可讀，直接接著 `evaluate()`，不要重新 `goto()`。

## 長期有效的知識
- `MODULE-CHECK.md` 被 `.gitignore` 排除，不在 Git，改錯無法還原；`HANDOFF.md` 與 `MODULE-CHECK-archive.md` 已納入 Git。
- SweetAlert2 刪除按鈕的 Token 在 JS 物件內（`'XOOPS_TOKEN_REQUEST': '...'`），不在網址。
- 測試資料庫 `ic`、前綴 `xx_`；mysql CLI 以 `--defaults-extra-file`（全域 xoops-module-check 設定）連線。
- 測試資料留在本機：表單 ofsn 1、3、4、6、7、8，以及非擁有者測試帳號 `tf_poster`（uid=138，有 `tad_form_post` 權限）；使用者說測試資料不用刪。
