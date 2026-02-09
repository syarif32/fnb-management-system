# File Tree: fnb-management-system

**Generated:** 2/1/2026, 8:39:53 AM
**Root Path:** `c:\xampp\htdocs\fnb-management-system`

```
├── 📁 app
│   ├── 📁 Actions
│   ├── 📁 DTOs
│   ├── 📁 Enums
│   │   ├── 🐘 AttendanceStatus.php
│   │   ├── 🐘 CostFrequency.php
│   │   ├── 🐘 OperationalCostType.php
│   │   ├── 🐘 OrderStatus.php
│   │   ├── 🐘 OrderType.php
│   │   ├── 🐘 PaymentMethod.php
│   │   ├── 🐘 PaymentStatus.php
│   │   ├── 🐘 StockMovementType.php
│   │   └── 🐘 UserRole.php
│   ├── 📁 Helpers
│   │   └── 🐘 helpers.php
│   ├── 📁 Http
│   │   ├── 📁 Controllers
│   │   │   ├── 📁 Api
│   │   │   │   ├── 🐘 AttendanceController.php
│   │   │   │   ├── 🐘 ProductController.php
│   │   │   │   ├── 🐘 ReportController.php
│   │   │   │   ├── 🐘 StoreController.php
│   │   │   │   └── 🐘 TransactionController.php
│   │   │   ├── 📁 Auth
│   │   │   │   └── 🐘 AuthenticatedSessionController.php
│   │   │   ├── 📁 Dashboard
│   │   │   │   └── 🐘 DashboardController.php
│   │   │   └── 🐘 Controller.php
│   │   ├── 📁 Middleware
│   │   └── 📁 Requests
│   ├── 📁 Models
│   │   ├── 🐘 Attendance.php
│   │   ├── 🐘 AttendanceSetting.php
│   │   ├── 🐘 BulkOrder.php
│   │   ├── 🐘 Category.php
│   │   ├── 🐘 GuestOrder.php
│   │   ├── 🐘 OperationalCost.php
│   │   ├── 🐘 OperationalCostCategory.php
│   │   ├── 🐘 Product.php
│   │   ├── 🐘 ProductCategory.php
│   │   ├── 🐘 ProductStockLog.php
│   │   ├── 🐘 Store.php
│   │   ├── 🐘 Transaction.php
│   │   └── 🐘 User.php
│   ├── 📁 Observers
│   ├── 📁 Policies
│   ├── 📁 Providers
│   │   └── 🐘 AppServiceProvider.php
│   ├── 📁 Repositories
│   ├── 📁 Services
│   │   ├── 📁 Attendance
│   │   │   └── 🐘 AttendanceService.php
│   │   ├── 📁 Financial
│   │   │   └── 🐘 OperationalCostService.php
│   │   ├── 📁 Order
│   │   │   └── 🐘 OrderService.php
│   │   ├── 📁 Product
│   │   │   ├── 🐘 ProductService.php
│   │   │   └── 🐘 StockService.php
│   │   ├── 📁 Store
│   │   │   └── 🐘 StoreService.php
│   │   └── 📁 Transaction
│   └── 📁 Traits
├── 📁 bootstrap
│   ├── 🐘 app.php
│   └── 🐘 providers.php
├── 📁 config
│   ├── 🐘 activitylog.php
│   ├── 🐘 app.php
│   ├── 🐘 auth.php
│   ├── 🐘 cache.php
│   ├── 🐘 database.php
│   ├── 🐘 filesystems.php
│   ├── 🐘 fnb.php
│   ├── 🐘 logging.php
│   ├── 🐘 mail.php
│   ├── 🐘 permission.php
│   ├── 🐘 queue.php
│   ├── 🐘 services.php
│   └── 🐘 session.php
├── 📁 database
│   ├── 📁 factories
│   │   └── 🐘 UserFactory.php
│   ├── 📁 migrations
│   │   ├── 🐘 0001_01_01_000001_create_cache_table.php
│   │   ├── 🐘 0001_01_01_000002_create_jobs_table.php
│   │   ├── 🐘 2026_01_31_100001_create_users_table.php
│   │   ├── 🐘 2026_01_31_100002_create_stores_table.php
│   │   ├── 🐘 2026_01_31_100003_create_store_user_table.php
│   │   ├── 🐘 2026_01_31_100004_create_product_categories_table.php
│   │   ├── 🐘 2026_01_31_100005_create_products_table.php
│   │   ├── 🐘 2026_01_31_100006_create_product_stock_logs_table.php
│   │   ├── 🐘 2026_01_31_100007_create_transactions_table.php
│   │   ├── 🐘 2026_01_31_100008_create_transaction_items_table.php
│   │   ├── 🐘 2026_01_31_100009_create_transaction_delete_logs_table.php
│   │   ├── 🐘 2026_01_31_100010_create_operational_cost_categories_table.php
│   │   ├── 🐘 2026_01_31_100011_create_operational_costs_table.php
│   │   ├── 🐘 2026_01_31_100012_create_attendance_settings_table.php
│   │   ├── 🐘 2026_01_31_100013_create_attendances_table.php
│   │   ├── 🐘 2026_01_31_100014_create_guest_orders_table.php
│   │   ├── 🐘 2026_01_31_100015_create_bulk_orders_table.php
│   │   ├── 🐘 2026_01_31_200953_create_permission_tables.php
│   │   ├── 🐘 2026_01_31_201005_create_activity_log_table.php
│   │   ├── 🐘 2026_01_31_201006_add_event_column_to_activity_log_table.php
│   │   ├── 🐘 2026_01_31_201007_add_batch_uuid_column_to_activity_log_table.php
│   │   └── 🐘 2026_02_01_012454_create_categories_table.php
│   ├── 📁 seeders
│   │   ├── 🐘 DatabaseSeeder.php
│   │   └── 🐘 RoleAndPermissionSeeder.php
│   └── ⚙️ .gitignore
├── 📁 docs
│   ├── 📁 api
│   ├── 📁 database
│   ├── 📁 deployment
│   └── 📁 user-manual
├── 📁 public
│   ├── 📁 exports
│   ├── 📁 images
│   ├── 📁 uploads
│   ├── ⚙️ .htaccess
│   ├── 📄 favicon.ico
│   ├── 🐘 index.php
│   └── 📄 robots.txt
├── 📁 resources
│   ├── 📁 css
│   │   └── 🎨 app.css
│   ├── 📁 js
│   │   ├── 📁 Components
│   │   │   ├── 📁 Charts
│   │   │   ├── 📁 Common
│   │   │   ├── 📁 Forms
│   │   │   │   └── 📄 ProductForm.jsx
│   │   │   ├── 📁 Tables
│   │   │   │   └── 📄 ProductTable.jsx
│   │   │   └── 📁 UI
│   │   │       ├── 📄 Button.jsx
│   │   │       ├── 📄 Card.jsx
│   │   │       └── 📄 Modal.jsx
│   │   ├── 📁 Contexts
│   │   ├── 📁 Hooks
│   │   ├── 📁 Layouts
│   │   │   └── 📄 AuthenticatedLayout.jsx
│   │   ├── 📁 Pages
│   │   │   ├── 📁 Attendance
│   │   │   │   └── 📄 Index.jsx
│   │   │   ├── 📁 Auth
│   │   │   │   └── 📄 Login.jsx
│   │   │   ├── 📁 Dashboard
│   │   │   │   └── 📄 Index.jsx
│   │   │   ├── 📁 Product
│   │   │   │   └── 📄 Index.jsx
│   │   │   ├── 📁 Report
│   │   │   │   └── 📄 Index.jsx
│   │   │   ├── 📁 Settings
│   │   │   │   └── 📄 Index.jsx
│   │   │   ├── 📁 Store
│   │   │   └── 📁 Transaction
│   │   │       └── 📄 POS.jsx
│   │   ├── 📁 Utils
│   │   ├── 📄 app.jsx
│   │   └── 📄 bootstrap.js
│   └── 📁 views
│       ├── 🐘 app.blade.php
│       └── 🐘 welcome.blade.php
├── 📁 routes
│   ├── 🐘 api.php
│   ├── 🐘 auth.php
│   ├── 🐘 console.php
│   └── 🐘 web.php
├── 📁 storage
│   ├── 📁 app
│   │   ├── 📁 backups
│   │   ├── 📁 exports
│   │   ├── 📁 imports
│   │   ├── 📁 private
│   │   │   └── ⚙️ .gitignore
│   │   ├── 📁 public
│   │   │   └── ⚙️ .gitignore
│   │   └── ⚙️ .gitignore
│   ├── 📁 debugbar
│   │   ├── ⚙️ .gitignore
│   │   ├── ⚙️ 01KGAVS9G0JAMNWS3N8W1PG62D.json
│   │   ├── ⚙️ 01KGAVW465DCYGBHVCTD0WN13H.json
│   │   ├── ⚙️ 01KGAVWHG0RPFNW0496QDKYBD9.json
│   │   ├── ⚙️ 01KGAVY7YD0X5MZ0JY42SAHK4N.json
│   │   ├── ⚙️ 01KGAW18P7C1F966JA3ZEEYCQN.json
│   │   ├── ⚙️ 01KGAW2MAAT2BV7XYY0KMJ5WQS.json
│   │   ├── ⚙️ 01KGAW3HW06PMW7FCX2W1GW534.json
│   │   ├── ⚙️ 01KGAWBFGAKK5RFMZ6TSAQBYAZ.json
│   │   ├── ⚙️ 01KGAWTRHB3FKE19B5QFSG1XM5.json
│   │   ├── ⚙️ 01KGAWVE6V83ZM8P3HTX60EAM1.json
│   │   ├── ⚙️ 01KGAY6AGBRZMJXPN20SB7VP52.json
│   │   ├── ⚙️ 01KGAYNKR250W7CEWMXWSSRAR2.json
│   │   ├── ⚙️ 01KGAZ4Q2TPSPBAMR2H7G0GJXT.json
│   │   ├── ⚙️ 01KGB9BTNZAX3MZ1FQS4QEAT7X.json
│   │   ├── ⚙️ 01KGB9C77K13RJ9X5528C1WBAK.json
│   │   ├── ⚙️ 01KGB9DTD78ZJJVS4HR1YYWPF4.json
│   │   ├── ⚙️ 01KGB9E3H2GQV9CTK5QJN2XFN3.json
│   │   ├── ⚙️ 01KGB9E650CZ2V2QVZJP0C5VRP.json
│   │   ├── ⚙️ 01KGB9F0PWANY2FS2B2FD3J9FY.json
│   │   ├── ⚙️ 01KGB9QZY00CQSK114R47MFG36.json
│   │   ├── ⚙️ 01KGB9R178RQGNFAG78M19SC5H.json
│   │   ├── ⚙️ 01KGB9S7KSCWHYGPT3DNRSHS64.json
│   │   ├── ⚙️ 01KGB9S8J02EY66837MWRE1PCV.json
│   │   ├── ⚙️ 01KGB9SCWSC3DAE7CMV0312NS0.json
│   │   ├── ⚙️ 01KGB9SDR9SQEXZ3V49DD3421Y.json
│   │   ├── ⚙️ 01KGBATTPF34G1VQVMZCPTFQ9W.json
│   │   ├── ⚙️ 01KGBATWBQ3HQBCV28PBJ5MMAM.json
│   │   ├── ⚙️ 01KGBAXS3DC6WHAG4YZ8EYBB6M.json
│   │   ├── ⚙️ 01KGBAXTH3E3Y400DCYJ0PWJNE.json
│   │   ├── ⚙️ 01KGBAY18J6V16F98EB65J98YG.json
│   │   ├── ⚙️ 01KGBB5PQWT8CQRC6PFRE4DWMS.json
│   │   ├── ⚙️ 01KGBB5Q9SHCTXFRW5WYEC926D.json
│   │   ├── ⚙️ 01KGBB5V83JGSY7JYNTCBQGT8E.json
│   │   ├── ⚙️ 01KGBB5W4EH5287J5M2ZRZ0SRF.json
│   │   ├── ⚙️ 01KGBBB8BVNQM1CWC9E40BEGV4.json
│   │   ├── ⚙️ 01KGBBC2M55FJY5VZC2QEFSV38.json
│   │   ├── ⚙️ 01KGBBDKRPWK6NN6EHHHTY7S9N.json
│   │   ├── ⚙️ 01KGBBDMK3BXXSE4WB2D5ZQ9CC.json
│   │   ├── ⚙️ 01KGBBE13QAJV7GHWSRF9BVPZC.json
│   │   ├── ⚙️ 01KGBBE1XPMF71BJT0RG7QEN21.json
│   │   ├── ⚙️ 01KGBBE72WJPJYK3FYMMD8GTTS.json
│   │   ├── ⚙️ 01KGBBHG2CHJQZ21BSD2VC3N4F.json
│   │   ├── ⚙️ 01KGBBHP2W9SXYBP9PG58HD6T5.json
│   │   ├── ⚙️ 01KGBBHRH6Y2QYGM55EBG6HY71.json
│   │   ├── ⚙️ 01KGBBN7YXBVZG3ZNSMNCJC2YC.json
│   │   ├── ⚙️ 01KGBBN8PTY4DF4MZ941RVPY1Z.json
│   │   ├── ⚙️ 01KGBBQ8KWHXJMGBAPYGCD9KAZ.json
│   │   ├── ⚙️ 01KGBBRD5ZV7PDMSBM9H9QQ4V6.json
│   │   ├── ⚙️ 01KGBBRRFJNAHSX4N06Y856YD2.json
│   │   ├── ⚙️ 01KGBBTSK6T9X21Q8C6GKQC16R.json
│   │   ├── ⚙️ 01KGBBXE6MC5PMN9E8Q2TEG8WH.json
│   │   ├── ⚙️ 01KGBBXHWYN0STJY0PRV77KQ17.json
│   │   ├── ⚙️ 01KGBBZ90WD05AT46SJDABYZKD.json
│   │   ├── ⚙️ 01KGBBZ9FQ8SER083481921EV6.json
│   │   ├── ⚙️ 01KGBBZDT7D7Z66J54N5FWHAAB.json
│   │   ├── ⚙️ 01KGBBZEKR48BZCV4FZP7S1PNH.json
│   │   ├── ⚙️ 01KGBBZXD49XCY3WQPYXMD196E.json
│   │   ├── ⚙️ 01KGBBZY6B0SR5SKRYD80G18K6.json
│   │   ├── ⚙️ 01KGBBZZ934MD3E9Y9PP35E4DW.json
│   │   ├── ⚙️ 01KGBC003MH9PRKP9WG0EK2C8W.json
│   │   ├── ⚙️ 01KGBC4VBZ6G6J7PZXEAB0Y5JY.json
│   │   ├── ⚙️ 01KGBC53YEVM7R02G1N1WR4C44.json
│   │   ├── ⚙️ 01KGBC57ZAMYJ3C98P2S2KRQRM.json
│   │   ├── ⚙️ 01KGBC5QEFHR5CQPX4F0B787WM.json
│   │   ├── ⚙️ 01KGBC5V943TD2JZFK765SJT3K.json
│   │   ├── ⚙️ 01KGBC640VSY56VHDMR3MX395T.json
│   │   ├── ⚙️ 01KGBC75HJ09TE5X2V347C8F2D.json
│   │   ├── ⚙️ 01KGBC7C0PV9S4AP4GTQ46VQVK.json
│   │   ├── ⚙️ 01KGBC7GQYB6A8A8PMPP8C4R9K.json
│   │   ├── ⚙️ 01KGBCAX3METE46YRZ66TJPZ15.json
│   │   ├── ⚙️ 01KGBCB21ATC646V96JM192Y0X.json
│   │   ├── ⚙️ 01KGBCB6R0JQYFMXSME343NBQQ.json
│   │   ├── ⚙️ 01KGBCFCECE2BCBTEV9RE5J45B.json
│   │   ├── ⚙️ 01KGBCFNC70BQHXGA7XBAYT28S.json
│   │   ├── ⚙️ 01KGBCFP5HYC20W50PT1A14K7C.json
│   │   ├── ⚙️ 01KGBCJ15890C1D0RX5PKYR2GH.json
│   │   ├── ⚙️ 01KGBCJ7YMD1QM1D41BH237AEY.json
│   │   ├── ⚙️ 01KGBCSZ5ZX6EXQRYR3B1Z38VP.json
│   │   ├── ⚙️ 01KGBCT03FND39WHMSBHQP8BCJ.json
│   │   ├── ⚙️ 01KGBD2JQWGHYKPXH5NKTWF3N3.json
│   │   ├── ⚙️ 01KGBD2KBEQHZERVNAM1W2KGV2.json
│   │   ├── ⚙️ 01KGBD80DCQWPGBBSWNG5EYZAY.json
│   │   ├── ⚙️ 01KGBD84YE36V4MZ1Q8PXJYS93.json
│   │   ├── ⚙️ 01KGBDAWTZ6MD3GRTN5GN20R0V.json
│   │   ├── ⚙️ 01KGBDGVMV7SKE9ZGTFRB0MGNJ.json
│   │   ├── ⚙️ 01KGBDGYQEFM8MY7KWFGGGA08N.json
│   │   ├── ⚙️ 01KGBDJVWWZ7SWY8M40HMTY31D.json
│   │   ├── ⚙️ 01KGBDN3N5KA3YSE1BV5Y0RZMN.json
│   │   └── ⚙️ 01KGBDN4HQ3C0YAKPRS3N47822.json
│   ├── 📁 framework
│   │   ├── 📁 sessions
│   │   │   ├── ⚙️ .gitignore
│   │   │   ├── 📄 3gJcJ2m0FbWefaThJzOfKJaZnnZ8lPe3B16l80tU
│   │   │   └── 📄 wbJ539vXJWYHOilZKQVuHjL2yhG7SNs7G7Otdh2H
│   │   ├── 📁 testing
│   │   │   └── ⚙️ .gitignore
│   │   ├── 📁 views
│   │   │   ├── ⚙️ .gitignore
│   │   │   ├── 🐘 64e7ed1a586270d6d59b837a1a439134.php
│   │   │   ├── 🐘 658233dc71bb86fec32df5aacabfded0.php
│   │   │   └── 🐘 88098982024de52e15dec5d3fef693b6.php
│   │   └── ⚙️ .gitignore
│   └── 📁 logs
│       └── ⚙️ .gitignore
├── 📁 tests
│   ├── 📁 Feature
│   │   ├── 📁 Attendance
│   │   ├── 📁 Product
│   │   ├── 📁 Store
│   │   ├── 📁 Transaction
│   │   └── 🐘 ExampleTest.php
│   ├── 📁 Unit
│   │   ├── 📁 Services
│   │   └── 🐘 ExampleTest.php
│   └── 🐘 TestCase.php
├── ⚙️ .editorconfig
├── ⚙️ .env.example
├── ⚙️ .gitattributes
├── ⚙️ .gitignore
├── 📝 README.md
├── 📄 artisan
├── ⚙️ composer.json
├── 📄 create-migrations-part1.sh
├── 📄 create-migrations-part2.sh
├── 📄 create-migrations-part3.sh
├── 📄 create-structure.sh
├── ⚙️ package-lock.json
├── ⚙️ package.json
├── ⚙️ phpunit.xml
├── 📄 setup-project.sh
├── 📝 struktur.md
└── 📄 vite.config.js
```

---
*Generated by FileTree Pro Extension*