<style>
  .banner-container {
    width: 100%;
    max-width: 100%; /* Giới hạn chiều rộng tối đa */
    margin: 0 auto;
    border-radius: 15px; /* Làm tròn các góc của khung banner */
    overflow: hidden; /* Đảm bảo hình ảnh không tràn ra ngoài khung */
  }

  .carousel-item img {
    height: 620px; /* Chiều cao hình ảnh */
    object-fit: cover; /* Đảm bảo hình ảnh lấp đầy khung mà không bị biến dạng */
    border-radius: 15px; /* Làm tròn các góc của hình ảnh */
  }

  /* Tùy chọn: Làm mờ các điều khiển */
  .carousel-control-prev-icon, 
  .carousel-control-next-icon {
    background-color: rgba(255, 255, 255, 0.5); /* Màu nền mờ cho các điều khiển */
    border-radius: 50%; /* Làm tròn các điều khiển */
  }
</style>

<div class="banner-container">
  <div id="carouselExampleFade" class="carousel slide carousel-fade">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="assets/images/poster-giay-1.jpeg" class="d-block w-100" alt="...">
      </div>
      <div class="carousel-item">
        <img src="assets/images/poster-giay-2.jpeg" class="d-block w-100" alt="...">
      </div>
      <div class="carousel-item">
        <img src="assets/images/poster-giay-3.jpeg" class="d-block w-100" alt="...">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</div>
