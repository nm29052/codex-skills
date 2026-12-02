# Mô hình hệ thống cá nhân

```mermaid
flowchart TD
  U["Bạn · mục tiêu và quyền phê duyệt"] --> M["AI Marketing Manager"]
  M --> SEO["SEO Agent"] & C["Content Agent"] & S["Social Agent"]
  M --> D["Design Agent"] & DEV["Coding Agent"] & A["Analytics Agent"]
  SEO & C & S & D & DEV & A --> L["Thư viện · 16 skill nghiệp vụ"]
  L --> X["Codex"] & P["Playwright"] & MCP["MCP / kết nối được cấp quyền"]
  X --> GH["GitHub"]
  P --> W["WordPress / trang thử"]
  MCP --> W & F["Facebook"] & GA["Google Analytics"] & SC["Search Console"] & AD["Google Ads"] & GH
  M --> Q["Kiểm duyệt và bàn giao"] --> U
```

- **Bạn** cung cấp brief, xác nhận thông tin về dự án và duyệt bước xuất bản hoặc chi tiền.
- **AI Marketing Manager** chia việc, chọn skill, chuyển giao bằng brief ngắn và tổng hợp tiến độ.
- **Sáu vai trò** được thực hiện trong Codex. Bảng điều phối nằm trong [skill quản lý](../skills/digital-marketing-manager/SKILL.md).
- **Tích hợp** phụ thuộc quyền truy cập của từng dự án. Có thể dùng file xuất để phân tích GA4, Search Console và Ads, dùng bản nháp offline cho WordPress hoặc Facebook và dùng Playwright cho preview cục bộ.
