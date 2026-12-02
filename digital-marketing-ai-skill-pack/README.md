# Digital Marketing AI Skill Pack cá nhân

Dùng cho một người tự lên kế hoạch, làm nội dung, chạy thử và đo kết quả cho các dự án của mình. Bắt đầu bằng `$digital-marketing-manager`, hoặc gọi thẳng một skill bên dưới.

## Chạy công việc đầu tiên

1. Điền phần liên quan trong mẫu hồ sơ và brief. Giữ bản đã điền ngoài repository.
2. Thử yêu cầu: “Dùng `$digital-marketing-manager`. Từ bài viết này, soạn hai bản Facebook Feed và cho tôi checklist kiểm duyệt. Giữ mọi thứ ở dạng nháp.”
3. Xem [sơ đồ hệ thống](docs/he-thong.md), kết quả theo từng vai và danh sách việc cần bạn duyệt.

## Thư viện

| Gọi trong Codex | Công việc |
| --- | --- |
| [`$dm-seo-audit`](skills/dm-seo-audit/SKILL.md) | Kiểm tra SEO kỹ thuật và chấm bài |
| [`$dm-seo-optimizer`](skills/dm-seo-optimizer/SKILL.md) | Tối ưu từ khóa và nội dung hiện có |
| [`$dm-content-marketer`](skills/dm-content-marketer/SKILL.md) | Viết bài website, nội dung social và bộ nội dung chiến dịch |
| [`$dm-programmatic-seo`](skills/dm-programmatic-seo/SKILL.md) | Thiết kế nhóm trang SEO từ dữ liệu có cấu trúc |
| [`$dm-marketing-ideas`](skills/dm-marketing-ideas/SKILL.md) | Tìm và xếp hạng ý tưởng marketing cá nhân |
| [`$dm-marketing-demand-acquisition`](skills/dm-marketing-demand-acquisition/SKILL.md) | Thiết kế thử nghiệm thu hút khách hàng và quảng cáo |
| [`$dm-frontend-design`](skills/dm-frontend-design/SKILL.md) | Thiết kế landing page cho chiến dịch cá nhân |
| [`$dm-github-integration`](skills/dm-github-integration/SKILL.md) | Quản lý repository, lịch sử thay đổi và PR của dự án marketing |
| [`$dm-code-reviewer`](skills/dm-code-reviewer/SKILL.md) | Rà soát mã landing page, tracking và tích hợp marketing |
| [`$dm-facebook-feed`](skills/dm-facebook-feed/SKILL.md) | Chuyển bài website thành bài Facebook |
| [`$dm-wordpress-workflow`](skills/dm-wordpress-workflow/SKILL.md) | Chuẩn bị bài đăng và kiểm thử quy trình WordPress |
| [`$dm-competitor-research`](skills/dm-competitor-research/SKILL.md) | So sánh nội dung và đề xuất giá trị của đối thủ |
| [`$dm-ad-creative`](skills/dm-ad-creative/SKILL.md) | Viết nội dung quảng cáo theo brief cá nhân hoặc brief thương hiệu được cung cấp |
| [`$dm-brand-visual-qa`](skills/dm-brand-visual-qa/SKILL.md) | Kiểm độ nhất quán hình ảnh theo hồ sơ cá nhân hoặc dự án |
| [`$dm-analytics-report`](skills/dm-analytics-report/SKILL.md) | Phân tích GA4, Search Console, Ads hoặc file xuất |
| [`$dm-publish-qa`](skills/dm-publish-qa/SKILL.md) | Kiểm duyệt trước khi công bố nội dung hoặc chạy quảng cáo |

## Cài trên Windows

Từ thư mục gói, chạy `powershell -NoProfile -File .\install.ps1`. Script thêm skill vào thư mục skill cá nhân đang dùng trên máy. Bản giống hệt được giữ nguyên, tên trùng với nội dung khác được báo để xử lý riêng. Mở lượt mới nếu Codex chưa nhận ra skill.

Bộ skill chạy được với brief, dữ liệu mẫu hoặc file xuất. Playwright hỗ trợ xem và thử giao diện. Quyền kết nối WordPress, Facebook, GA4, Search Console và Google Ads được thiết lập riêng theo dự án.

[Nguồn và cách chuyển thể](docs/nguon.md) · [Ví dụ từ brief đến báo cáo](docs/vi-du.md)
