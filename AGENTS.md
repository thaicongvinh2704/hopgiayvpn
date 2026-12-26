# Điều phối công việc cho VPN Packaging

## Bảo vệ WordPress trên hosting

Khi được phép đẩy thay đổi cho website, đọc `docs/plesk-wp-content.md`. Kiểm thử rồi dùng `python tools/publish-plesk.py --push` từ commit đã duyệt để đưa main và nhánh phát hành lên Git cùng lúc. Plesk chỉ nhận `plesk-wp-content` tại `/httpdocs/wp-content`. Không deploy main vào thư mục web. Báo riêng mọi thay đổi cần triển khai nằm ngoài bốn thư mục được phép.

Áp dụng với hopgiayvpn.com và các bản local, QA, Git của dự án. Xác định mục đích từ yêu cầu và ngữ cảnh gần nhất, kể cả câu hỏi ngắn, không dấu hoặc tình huống giả định. Với mỗi phần việc khớp bên dưới, **dùng công cụ đọc tệp SKILL.md của skill tương ứng trước khi phân tích hoặc trả lời**, dù có thể trả lời bằng kiến thức sẵn có. Tìm theo đường dẫn trong danh mục skill của phiên. Dùng lại bản đã đọc nếu còn trong ngữ cảnh và chưa đổi. Chỉ đọc tài liệu con cần thiết.

Nếu có nhiều phần việc độc lập, áp dụng đúng quy trình cho từng phần. Không nạp cả bộ chỉ vì thấy từ SEO, AI hay Vietnam. Nếu người dùng chỉ định skill, ưu tiên yêu cầu đó. Nếu thiếu hoặc không đọc được tệp, nêu giới hạn và tiếp tục phần kiểm chứng được. Câu hỏi ngoài dự án, việc Git thuần túy và việc quản lý chính các skill không tự kích hoạt quy trình SEO.

## Chọn theo kết quả người dùng cần

- **Từ khóa và URL** — `vpn-keyword-intelligence` cho chọn trang đích, từ đồng nghĩa, nhu cầu theo nước, truy vấn thiếu, trùng ý định và bản đồ từ khóa nhiều trang. Bao gồm câu hỏi ngắn nên dùng trang nào, có nên tách trang hoặc đảo vị trí “Vietnam”. Nếu chỉ chọn URL hoặc phân nhóm truy vấn, dùng riêng skill này. Việc một danh mục hay SKU là ứng viên không đồng nghĩa với yêu cầu tối ưu nội dung của trang đó.
- **AI và GEO** — `vpn-ai-visibility` cho đo còn hay mất hiển thị, so theo kỳ, phân biệt lượt nhắc, trích dẫn, đề xuất và truy cập từ AI. `ai-seo` cho chiến lược nội dung để AI hiểu và trích dẫn. Chỉ kết hợp khi cần cả đo lường và chiến lược.
- **Kiểm tra SEO** — `vpn-seo-monitor` cho so hai phiên bản, kiểm tra sau pull/deploy, sai lệch so với bản duyệt, theo dõi lỗi liên kết hoặc tín hiệu URL theo thời gian. `seo-audit` cho chẩn đoán SEO tổng quát, tìm nguyên nhân mất traffic hoặc lỗi lập chỉ mục từ đầu.
- **Danh mục, sản phẩm và bài viết** — `vpn-category-optimization` cho danh mục WooCommerce product_cat, lưới mẫu và phân vai với trang xưởng. `vpn-product-signal-optimization` cho từng SKU, gồm cả từ khóa, nội dung, ảnh và báo giá trong phạm vi mẫu đó. `vpn-blog-production` cho lập dàn ý hoặc sản xuất blog. Trang xưởng độc lập không mặc định là danh mục.
- **Giao diện** — `ui-ux-pro-max` khi chỉ sửa UI/UX, kể cả trên trang sản phẩm hoặc danh mục. Giữ nội dung, liên kết và tín hiệu SEO ngoài phạm vi yêu cầu.
- **Báo giá** — `vpn-conversion-optimization` cho đối soát số đơn với sự kiện, đo trùng hoặc thiếu lead, phễu GA4, GTM, Google Ads và sai ngữ cảnh biểu mẫu. Việc chỉ so giao diện sau deploy dùng quy trình kiểm sau deploy. Nếu cần chẩn đoán dữ liệu gửi hoặc sự kiện, áp dụng thêm quy trình báo giá.
- **Đối thủ** — `vpn-competitor-monitor` cho so các mốc thời gian, thay đổi thông số, MOQ hoặc điều kiện chào hàng. `competitor-profiling` cho nghiên cứu và lập hồ sơ ban đầu khi chưa có yêu cầu so theo thời gian.
- **Uy tín và nguồn dẫn** — `vpn-authority-building` cho thẩm định nguồn độc lập, backlink, nhắc thương hiệu trên báo hoặc hiệp hội và cơ hội xây dựng uy tín. Đếm nguồn trong câu trả lời AI thuộc quy trình đo hiển thị AI.

## Giới hạn công việc

Quy tắc chọn skill không tự cấp quyền sửa website, dùng dịch vụ trả phí, gửi form hay liên hệ bên ngoài. Tôn trọng phạm vi người dùng đã cho phép đối với local, Git và triển khai. Phân biệt dữ liệu quan sát, giả định và bước chưa kiểm tra. Không tự kết luận đã dùng skill nếu chưa đọc hướng dẫn.
