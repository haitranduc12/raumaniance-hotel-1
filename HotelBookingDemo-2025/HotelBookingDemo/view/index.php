<?php
include 'header.php';
include_once '../model/connect.php';
include_once '../model/model_ks.php';

// Khởi tạo model và lấy tất cả các loại phòng từ CSDL
$data_handler = new data_contact($conn);
$room_types = $data_handler->get_all_room_types();
?>

  <!-- Banner ảnh -->
  <section class="hero">
    <img src="<?php echo BASE_URL; ?>view/image/logobia.png" alt="Khách sạn Raumaniance">
  </section>

  <!-- Nội dung giới thiệu -->
  <section class="container intro">
    <div>
      <h1 class="section-title section-title-left">Giới thiệu Raumaniance</h1>
      <p>Chào mừng bạn đến với Raumaniance Hotel – nơi không gian nghỉ dưỡng đẳng cấp hòa quyện cùng dịch vụ chuyên nghiệp và tận tâm.</p>
      <p>Nằm ở vị trí đắc địa, Raumaniance Hotel tự hào mang đến cho quý khách một trải nghiệm lưu trú khó quên. Với kiến trúc tinh tế, mỗi phòng nghỉ của chúng tôi đều được thiết kế sang trọng, đầy đủ tiện nghi hiện đại, đảm bảo sự thoải mái và riêng tư tuyệt đối.</p>
      <p>Tại đây, quý khách không chỉ được tận hưởng không gian yên bình để thư giãn mà còn có cơ hội trải nghiệm các dịch vụ cao cấp như nhà hàng ẩm thực Á-Âu, quầy bar sôi động và phòng gym với trang thiết bị hiện đại. Đội ngũ nhân viên chuyên nghiệp và thân thiện của chúng tôi luôn sẵn sàng phục vụ 24/7, cam kết mang đến sự hài lòng tuyệt đối cho mọi nhu cầu của bạn.</p>
      <p>Hãy để Raumaniance Hotel trở thành điểm dừng chân lý tưởng cho chuyến đi của bạn, dù là nghỉ dưỡng hay công tác. Chúng tôi tin rằng, mỗi khoảnh khắc tại đây sẽ là một kỷ niệm đáng nhớ.</p>
    </div>
    <div>
      <img src="<?php echo BASE_URL; ?>view/image/phong-don.jpeg" alt="Phòng khách sạn sang trọng tại Raumaniance">
    </div>
  </section>

  <!-- Tại sao chọn chúng tôi -->
  <section class="container why-choose-us">
    <h2 class="section-title">Tại Sao Nên Chọn Raumaniance Hotel?</h2>
    <div class="reasons">
      <div class="reason">
        <h4>Sạch sẽ</h4>
        <p>Sạch sẽ, thoáng mát, yên tĩnh là mục tiêu chúng tôi đặt ra và luôn tuân thủ chúng.</p>
      </div>
      <div class="reason">
        <h4>Chuyên nghiệp</h4>
        <p>Với kinh nghiệm dày dặn trong việc quản lý khách sạn chúng tôi tự tin mang lại trải nghiệm tốt nhất.</p>
      </div>
      <div class="reason">
        <h4>Tận Tâm</h4>
        <p>Luôn nỗ lực phục vụ quý khách một cách tốt nhất.</p>
      </div>
    </div>
  </section>

  <!-- Các loại phòng -->
  <section class="container room-types">
    <h2 class="section-title">Các Loại Phòng Nổi Bật</h2>
    <div class="rooms-container">
      <?php foreach ($room_types as $room): ?>
        <div class="room-card">
          <img src="<?php echo BASE_URL . htmlspecialchars($room['image']); ?>" alt="<?php echo htmlspecialchars($room['name']); ?>">
          <div class="room-info">
            <h3><?php echo htmlspecialchars($room['name']); ?></h3>
            <a href="order/order.php?room=<?php echo $room['room_key']; ?>" class="btn-book">Đặt Ngay</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

<?php
include 'footer.php';
?>