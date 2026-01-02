<div class="mt-4">
    <h5>Nhập mã giảm giá</h5>
        <form id="discount-form">
            <div class="input-group" style="width:300px;">
                <input type="text" id="discount_code" class="form-control" placeholder="Mã giảm giá" name="discount_code" required>
                <button type="button" id="apply-discount" class="btn btn-primary">Áp dụng</button>
            </div>
        </form>
    <div id="discount-message" class="mt-2"></div>
</div>
<script>
    document.getElementById('apply-discount').addEventListener('click', function () {
        var discountCode = document.getElementById('discount_code').value;
        var categoryId = <?= $citem['catid']; ?>; // ID danh mục sản phẩm

        if (discountCode.trim() !== "") {
            console.log("Gửi mã giảm giá:", discountCode);
            $.ajax({
                type: "POST",
                url: "checkVoucher.php",
                data: { discount_code: discountCode, category_id: categoryId },
                success: function (response) {
                    console.log("Phản hồi từ server:", response);
                    var result = JSON.parse(response);
                    var messageElement = document.getElementById('discount-message');

                    if (result.valid) {
                        messageElement.innerHTML = `<span class="text-success">${result.message}</span>`;
                        // Lưu discount_amount vào sessionStorage
                        sessionStorage.setItem("discount_amount", result.discount_amount);
                        updateTotalPrice(result.discount_amount);
                    } else {
                        messageElement.innerHTML = `<span class="text-danger">${result.message}</span>`;
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Lỗi AJAX:", status, error);
                    document.getElementById('discount-message').innerHTML = "<span class='text-danger'>Lỗi hệ thống. Vui lòng thử lại.</span>";
                }
            });
        } else {
            document.getElementById('discount-message').innerHTML = "<span class='text-danger'>Vui lòng nhập mã giảm giá.</span>";
        }
    });
</script>