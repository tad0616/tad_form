# Tad Form 開發指引

## 模組概述

- 用途：線上表單／報名表模組，可建立表單、設定欄位、前台填報、檢視與審核結果、寄發通知信、匯出 Excel。
- 前台入口：
  - `index.php`：表單列表、填寫、檢視填報內容（依 `op` 分派）
  - `manager.php`：表單、欄位、填報結果的管理（依 `op` 分派）
  - `add.php`：只做轉址到 `manager.php`
  - `excel.php`：匯出填報結果（使用 tadtools 內的 PHPExcel）
  - `save_sort.php`：欄位拖曳排序（AJAX）
  - `mkpic.php`：驗證碼圖片
  - `interface.php`：前台選單，並呼叫 `Tools::get_session()` 建立權限 session
- 後台：`admin/main.php` 只設定 `tad_form_post`（發布表單）群組權限。
- 區塊：`blocks/tad_form.php`（表單列表）、`blocks/tad_one_form.php`（單一表單）。
- 類別（`XoopsModules\Tad_form`）：
  - `Tad_form_main`、`Tad_form_col`、`Tad_form_fill`、`Tad_form_value`：分別對應同名資料表，皆為靜態方法（`get`、`get_all`、`create`、`store`、`update`、`destroy`…），各自以 `$filter_arr` 宣告欄位過濾方式
  - `Tools`：`filter()`／`filter_all_data()` 欄位過濾、`get_and_where()`／`get_order()` 組 SQL 片段、`chk_is_adm()` 權限檢查、`get_session()`、`send_now()` 寄信
  - `Update`：升級檢查與異動
- 模板：前台主模板 `templates/tad_form_index.tpl` 依 `$now_op` 載入 `templates/op_<op>.tpl`；新增 `op` 畫面時要對應新增 `op_*.tpl`。

## 上層 XOOPS 開發指引

- 網站層共用規範：`../../CLAUDE.md`（相對於本檔）。已在 context 中就不重讀；否則在修改程式／樣板／資料表或安排測試前先讀。
- 讀不到時明確回報；與本檔規則衝突時先指出，不自行取捨。

## 開工前讀什麼

| 任務主題 | 先讀文件 |
|---|---|
| 權限、身分判斷 | `class/Tools.php`（`chk_is_adm`、`get_session`）、`interface.php` |
| 資料表結構與升級 | `sql/mysql.sql`、`class/Update.php`、`include/onUpdate.php` |
| 前台填報流程 | `index.php`、`class/Tad_form_fill.php`、`class/Tad_form_value.php` |
| 表單與欄位管理 | `manager.php`、`class/Tad_form_main.php`、`class/Tad_form_col.php` |
| 欄位輸出／過濾 | `class/Tools.php`（`filter`）＋該類別的 `$filter_arr` |

## 編碼慣例

- 權限以 session 判斷：`$_SESSION['tad_form_adm']`（站長）、`$_SESSION['tad_form_manager']`（具 `tad_form_post` 權限）、`$_SESSION['my_form']`（自己建立的表單），由 `Tools::get_session()` 建立並快取；調整權限邏輯後需 `Tools::get_session(true)` 或重新登入才會反映。頁面權限檢查一律用 `Tools::chk_is_adm()`。
- 讀寫資料沿用各類別的 `$filter_arr` 搭配 `Tools::filter()` 的 `read`／`write`／`edit` 模式，不在業務邏輯另寫過濾或跳脫。
- 資料表異動寫成 `Update::chk_xxx()`／`Update::go_xxx()` 一組，再由 `include/onUpdate.php` 呼叫。
- **無障礙修正 API**：程式中凡有呼叫 `Wcag::amend()` 者（目前 `class/Tools.php` 仍有），一律改用 `AccessibilityFixer::of()`；新增程式也不得再使用 `Wcag::amend()`。改寫時一併確認 `use` 匯入與命名空間正確，並核對參數與回傳值的用法與原呼叫相符。

## 邊界

- `xoops_version.php` 目前宣告 `min_php = 5.4`、`min_xoops = '2.5.10'`，低於上層規範；修改該檔時依上層規範調整並記入 `README`。

## 驗證

- 以管理員登入後：`http://localhost/modules/tad_form/manager.php?op=tad_form_main_create` 建立表單 → 新增欄位 → 到 `index.php` 填寫送出 → `manager.php?op=tad_form_fill_index&ofsn=<ofsn>` 確認結果出現 → `excel.php?ofsn=<ofsn>` 確認可匯出。
- 以一般會員／訪客各開一次 `index.php` 與 `manager.php`，確認權限限制正確（無權限者應被導回）。

## 瀏覽網站

需要瀏覽或操作網頁時使用 ego-browser skill。需要登入時記下 TaskSpace ID，呼叫 `handOff()` 後停下（不呼叫 `finish()`），等我回覆「已登入」或「登入完成」再接回同一個 TaskSpace。

## 修補追蹤與交接

若模組根目錄有 `MODULE-CHECK.md`，接手稽核或修補前先讀問題清單與最近一筆紀錄（最新在最上方），再依問題編號核對原始碼及驗證結果。「已修正但未驗證」不等於結案。追蹤檔不是開發指引，也不構成修改授權。
