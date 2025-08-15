<?php
// Số lượng sách
$totalBooks = 100;
 
// Tạo mảng sách (giả lập)
$books = [];
for ($i = 1; $i <= $totalBooks; $i++) {
    $books[] = [
        "ten" => "Tensach" . $i,
        "noidung" => "Noidung" . $i
    ];
}
 
// Số dòng mỗi trang
$perPage = 10;
 
// Xác định trang hiện tại
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
 
// Tính tổng số trang
$totalPages = ceil($totalBooks / $perPage);
 
// Kiểm tra tính hợp lệ của trang
if ($page < 1) {
    $page = 1;
} elseif ($page > $totalPages) {
    $page = $totalPages;
}
 
// Tính vị trí bắt đầu
$start = ($page - 1) * $perPage;
 
// Lấy dữ liệu sách cho trang hiện tại
$currentBooks = array_slice($books, $start, $perPage);
 
// Bắt đầu tạo nội dung HTML
$htmlContent = "<table border='1' cellspacing='0' cellpadding='5'>";
$htmlContent .= "<tr><th>STT</th><th>Tên sách</th><th>Nội dung sách</th></tr>";
foreach ($currentBooks as $index => $book) {
    $stt = $start + $index + 1;
    $htmlContent .= "<tr>";
    $htmlContent .= "<td>{$stt}</td>";
    $htmlContent .= "<td>{$book['ten']}</td>";
    $htmlContent .= "<td>{$book['noidung']}</td>";
    $htmlContent .= "</tr>";
}
$htmlContent .= "</table>";
 
// Hiển thị nút phân trang
$htmlContent .= "<div style='margin-top: 20px;'>";
for ($i = 1; $i <= $totalPages; $i++) {
    if ($i == $page) {
        $htmlContent .= "<strong>$i</strong> ";
    } else {
        $htmlContent .= "<a href='?page=$i'>$i</a> ";
    }
}
$htmlContent .= "</div>";
 
// In toàn bộ nội dung HTML
echo $htmlContent;
?>