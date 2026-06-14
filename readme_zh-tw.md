# CC Cookies Visitor Counter

CC Cookies Visitor Counter 是一個輕量 WordPress 訪客計數外掛，使用第一方 cookie UUID 記錄每日不重複訪客。

## 短代碼

- `[cc_visitor_count]` 顯示累積每日訪客紀錄總數。
- `[cc_visitor_today]` 顯示今日不重複訪客數。

## 隱私說明

外掛會儲存：

- 訪客 UUID
- 來訪日期
- 來訪時間

外掛不儲存 IP、User Agent、來源網址或個人資料。

## 運作方式

前台 JavaScript 會建立或讀取 `cc_cvc_visitor_id` cookie，並透過 `admin-ajax.php` 記錄每日來訪。
