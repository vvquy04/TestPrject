<div class="login-container">
    <div class="login-branding">
        <div class="logo-container">
            <img src="/assets/images/tlu.png" alt="Logo Đại học Thủy lợi" class="logo">
            <div class="university-name">QUẢN LÝ KÝ TÚC XÁ <br> ĐẠI HỌC THỦY LỢI</div>
        </div>
    </div>

    <div class="login-form">
        <h2 class="form-title">Đăng nhập</h2>
        
        <?php if (isset($error)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form action="/login" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
            
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" id="username" class="form-input" 
                       placeholder="Mã đăng nhập" required autofocus>
            </div>
            
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" class="form-input" 
                       placeholder="Mật khẩu" required>
            </div>
            
            <button type="submit" class="login-btn">
                <i class="fas fa-sign-in-alt"></i> Đăng nhập
            </button>
        </form>
        
        <div class="footer">
            © 2025 Đại học Thủy lợi
        </div>
    </div>
</div>
