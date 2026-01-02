<?php 
// session_start();
include('function/userfunctions.php');
include('includes/header.php');
include('includes/slider.php')
?>
<link rel="stylesheet" href="assets/css/styles.css">

<div class="py-5">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2">
                <div class="sidebar">
                    <h4>Danh Mục</h4>
                    <ul>
                        <?php
                        $categories = getAll('category');
                        if (mysqli_num_rows($categories) > 0) {
                            foreach ($categories as $item) {
                                ?>
                                <li>
                                    <a href="product.php?category=<?= $item['id'] ?>">
                                        <img src="uploads/<?= $item['image'] ?>" alt="<?= $item['name']; ?>" class="category-image">
                                        <?= $item['name']; ?>
                                    </a>
                                </li>
                                <?php
                            }
                        } else {
                            echo "<li>Không có danh mục nào</li>";
                        }
                        ?>
                    </ul>
                </div>
            </div>

            <!-- Content -->
            <div class="col-md-10">
                <div class="section-title">
                    <h4 class="animated-title">Sản phẩm mới</h4>
                    <div class="underline"></div>
                </div>
                <div class="row">
                    <?php
                    $trendingProduct = getAllTrending();
                    if (mysqli_num_rows($trendingProduct) > 0) {
                        foreach ($trendingProduct as $item) {
                            ?>
                            <div class="col-md-3 mb-4 col-custom">
                                <div class="card category-card h-100">
                                    <a href="product-view.php?productid=<?= $item['id'] ?>">
                                        <img src="uploads/<?= $item['image'] ?>" alt="<?= $item['productName']; ?>" class="card-img-top">
                                        <div class="card-body">
                                            <h5 class="card-title"><?= $item['productName']; ?></h5>
                                            <p class="card-price"><?= number_format($item['price'], 0, ',', '.') . ' VNĐ'; ?></p>
                                            <div class="mt-auto">
                                                <a href="product-view.php?productid=<?= $item['id'] ?>" class="btn btn-primary w-100">Xem chi tiết</a>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>
                <!-- Chatbot Section -->
            </div>
        </div>
    </div>
</div>

<!-- Chatbot Section -->
<div class="chatbot-container" id="chatbot-container">
    <div class="chatbot-header" onclick="toggleChatbot()">Chatbot</div>
    <div class="chatbot-messages" id="chat-messages"></div>
    <div class="chatbot-input" id="chatbot-input">
        <input type="text" id="chat-input" placeholder="Nhập câu hỏi của bạn..." />
        <button onclick="sendChatMessage()">Gửi</button>
    </div>
</div>

<!-- Optional Button to Toggle Chatbot -->
<button class="chatbot-toggle-btn" onclick="toggleChatbot()">💬</button>
<div class="py-5 bg-f2f2f2">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4 class="text-danger fw-bold">Thông tin</h4>
                <div class="underline mb-2"></div>
                <p>Thành lập ngày 07/08/1998, THỜI TRANG VIỆT là thương hiệu uy tín hàng đầu Việt Nam...</p>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<script>
// Send chat message function
function sendChatMessage() {
    var userMessage = document.getElementById('chat-input').value;
    var chatMessages = document.getElementById('chat-messages');

    if (userMessage.trim() === "") {
        return; // Ignore empty messages
    }

    // Display the user's message in the chat window
    var userMessageElement = document.createElement('div');
    userMessageElement.classList.add('user-message');
    userMessageElement.textContent = userMessage;
    chatMessages.appendChild(userMessageElement);

    // Clear the input field
    document.getElementById('chat-input').value = '';

    // Send the message to the API
    fetch(`http://localhost:3333/api/chatbot/${encodeURIComponent(userMessage)}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json()) 
    .then(data => {
        // Display the chatbot's response
        var chatbotMessageElement = document.createElement('div');
        chatbotMessageElement.classList.add('chatbot-message');
        chatbotMessageElement.textContent = data.result || 'No response from chatbot';
        chatMessages.appendChild(chatbotMessageElement);
        
        // Scroll to the latest message
        chatMessages.scrollTop = chatMessages.scrollHeight;
    })
    .catch((error) => {
        console.error('Error:', error);
        var chatbotMessageElement = document.createElement('div');
        chatbotMessageElement.classList.add('chatbot-message');
        chatbotMessageElement.textContent = "Sorry, there was an error processing your message.";
        chatMessages.appendChild(chatbotMessageElement);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    });
}

// Toggle chatbot container's visibility
function toggleChatbot() {
    var chatbotContainer = document.getElementById('chatbot-container');

    // Only toggle the chatbot container, leave the icon visible
    if (chatbotContainer.classList.contains('collapsed')) {
        chatbotContainer.classList.remove('collapsed');
    } else {
        chatbotContainer.classList.add('collapsed');
    }
}
</script>
