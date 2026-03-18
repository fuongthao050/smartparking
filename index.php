<?php 
// index.php
include 'includes/header.php'; 
?>

<div class="main-container">
    <div class="sidebar">
        <div class="search-area">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Nhập địa điểm (VD: Hồ Gươm)...">
                <button id="btnSearchLoc" class="btn-primary" title="Tìm địa điểm"><i class="fas fa-search-location"></i></button>
            </div>

            <div style="margin-top: 10px; display: flex; gap: 5px;">
                <button id="btnLocate" class="btn-primary" style="flex:1; background-color: #2A9D8F;" title="Xem vị trí của tôi">
                    <i class="fas fa-crosshairs"></i> Tôi ở đâu?
                </button>
                <button id="btnShare" class="btn-primary" style="flex:1; background-color: #E76F51;" title="Copy link vị trí">
                    <i class="fas fa-share-alt"></i> Chia sẻ
                </button>
            </div>

            <div style="margin-top: 10px;">
                <button id="btnFilter" class="btn-primary" style="width:100%; background-color: #264653;">
                    <i class="fas fa-filter"></i> Tải lại danh sách
                </button>
            </div>
        </div>

        <div id="parkingList" class="parking-list">
            <div style="text-align:center; padding:20px; color:#666;">
                <i class="fas fa-map-marked-alt" style="font-size: 40px; margin-bottom: 10px;"></i><br>
                Đang tải dữ liệu...
            </div>
        </div>
    </div>

    <div class="map-container">
        <div id="map"></div>
    </div>
</div>

<div id="bookingModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">×</span>
        <h3 style="color: #4A9D8F; text-align: center; margin-top: 0;">Đặt chỗ giữ xe</h3>
        
        <div class="parking-info" style="margin-bottom: 15px; border-bottom: 1px dashed #ccc; padding-bottom: 10px;">
            <h4 id="parking_name_display" style="margin: 0 0 5px;">Tên bãi xe</h4>
            <div style="font-size: 14px; color: #666;">Giá vé: <span id="price_display" style="font-weight:bold; color:#E9C46A;">0</span> đ/giờ</div>
        </div>

        <form id="bookingForm">
            <input type="hidden" id="parking_id" name="parking_id">
            
            <div class="form-group">
                <label>Biển số xe</label>
                <input type="text" name="license_plate" class="form-control" placeholder="VD: 30A-123.45" required style="text-transform: uppercase;">
            </div>

            <div class="row" style="display: flex; gap: 10px;">
                <div class="col" style="flex: 1;">
                    <div class="form-group">
                        <label>Giờ gửi</label>
                        <input type="datetime-local" id="start_time" name="start_time" class="form-control" required>
                    </div>
                </div>
                <div class="col" style="flex: 1;">
                    <div class="form-group">
                        <label>Giờ lấy (Dự kiến)</label>
                        <input type="datetime-local" id="end_time" name="end_time" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Hình thức thanh toán</label>
                <div class="payment-methods">
                    <label class="payment-opt">
                        <input type="radio" name="payment_method" value="vnpay" checked>
                        <img src="data:image/png;base64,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" alt="VNPAY">
                        <span style="font-size:13px">Ví VNPAY</span>
                    </label>
                    <label class="payment-opt">
                        <input type="radio" name="payment_method" value="cash">
                        <i class="fas fa-wallet" style="color: #28a745;"></i>
                        <span style="font-size:13px">Tiền mặt</span>
                    </label>
                </div>
            </div>

            <div class="total-price-box">
                Tạm tính: <span id="total_amount_display">0</span> đ
            </div>

            <?php if (isLoggedIn()): ?>
                <button type="submit" class="btn-primary btn-confirm" style="width: 100%; padding: 12px; font-size: 16px;">
                    <i class="fas fa-check-circle"></i> Xác nhận Đặt chỗ
                </button>
            <?php else: ?>
                <a href="login.php" class="btn-primary" style="display:block; text-align:center; text-decoration:none;">
                    Vui lòng đăng nhập để đặt chỗ
                </a>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>