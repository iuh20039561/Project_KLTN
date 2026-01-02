<?php

session_start();

// if (isset($_SESSION['auth'])) {
//     $_SESSION['message'] = "Bạn đã đăng nhập rồi!";
//     header('Location: index.php');
//     exit();
// }

include('includes/header.php');
?>
<main role="main" class="mb-2">


    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="image-overlay">
                    <!-- <img src="https://nhaxinh.com/wp-content/uploads/2021/11/nha-xinh-gioi-thieu-chat-luong-251121.jpg"
                        alt="Background Image"> -->
                    <div class="overlay-text">
                        <h1>Welcome to THỜI TRANG VIỆT</h1>
                        <p>Chào bạn đã đến với chúng tôi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Block content -->
    <div class="container mt-2">
        <h1 class="text-center">Giá trị và sự khác biệt</h1>
        <hr>
        <div class="row">
            <div class="col col-md-12">
                <h5 class="text-center">Ra đời từ ý tưởng tạo nên sự khác biệt, THỜI TRANG VIỆT đã giữ vững và phát triển
                    trở thành vị trí hàng đầu trong thị trường THỜI TRANG VIỆT Nam. Đến nay, THỜI TRANG VIỆT đã có nhiều cửa
                    hàng quy mô và chuyên nghiệp tại các thành phố lớn là Hà Nội và TP.HCM, Bình Dương.</h5>
                <p class="text-center">Với mong muốn phát triển thương hiệu Việt bằng nội lực, Nhà Xinh đã chú trọng vào
                    thiết kế và sản xuất nội thất trong nước. Danh mục sản phẩm của THỜI TRANG VIỆT thường xuyên được đổi
                    mới và cập nhật, liên tục cung cấp cho khách hàng các dòng sản phẩm theo xu hướng mới nhất. Do chính
                    người Việt thiết kế và sản xuất, nội thất thương hiệu THỜI TRANG VIỆT luôn phù hợp với cuộc sống Á
                    Đông, đem đến sự tiện nghi hoàn hảo trong mọi không gian sống.</p>
                <div class="text-center">
                    <a href="index.php" class="btn btn-primary btn-lg">Ghé thăm THỜI TRANG VIỆT <i class="fa fa-forward"
                            aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col col-md-12">
                <h1 class="tieu-de">Chúng tôi ở đây!</h1>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col col-md-12">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.8582379826526!2d106.68427047480561!3d10.822158889329412!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3174deb3ef536f31%3A0x8b7bb8b7c956157b!2zVHLGsOG7nW5nIMSQ4bqhaSBo4buNYyBDw7RuZyBuZ2hp4buHcCBUUC5IQ00!5e0!3m2!1svi!2s!4v1710656405901!5m2!1svi!2s"
                width="100%" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
            </div>
        </div>
    </div>
    <!-- End block content -->
</main>
<?php include('includes/footer.php'); ?>