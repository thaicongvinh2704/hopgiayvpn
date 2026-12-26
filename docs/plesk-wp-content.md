# Đưa mã VPN lên Plesk

Giữ mã nguồn ở main. Trong một worktree sạch đã kiểm tra, chạy `python tools/publish-plesk.py` để xem số tệp. Sau khi duyệt commit và được phép đưa lên Git, chạy `python tools/publish-plesk.py --push` để cập nhật main và plesk-wp-content cùng lúc. Chỉ dùng thêm `--init` một lần khi nhánh chưa tồn tại. Không dùng push cưỡng bức. Đẩy main riêng sẽ không cập nhật bản Plesk.

## Trên Plesk

Giữ nhánh **plesk-wp-content**, chế độ **Manual**, đích **/httpdocs/wp-content**. Kiểm tra đúng cả nhánh và đích trước khi bấm Pull now và Deploy now. Không đổi về main hoặc /httpdocs. Không cần lệnh chạy sau triển khai.

Gói gồm mu-plugins, themes/custom-box-theme, plugins/vpn-live-chat và plugins/vpn-gmail-smtp. Bộ tạo sử dụng các tệp đã commit. Lõi, wp-config.php, tệp gốc, plugin bên thứ ba, uploads, nội dung ngoài wp-content và database do hosting quản lý. Tệp mới trong tools, seo-content hay uploads cần quy trình riêng nếu tính năng phụ thuộc chúng. Không triển khai trực tiếp commit gỡ lõi ở thư mục web vì Plesk có thể xóa tệp tương ứng.

## Kiểm tra và hoàn tác

Kiểm tra phiên bản lõi, checksum, trang chủ, danh mục, SKU, liên hệ và luồng báo giá. Khi cần hoàn tác mã tùy chỉnh, tạo commit revert đã duyệt trên main và chạy lại quy trình phát hành. Không phục hồi toàn bộ database để hoàn tác mã. Không dùng nhánh phát hành để cài WordPress hoặc làm thư mục phát triển.
