<div class="contact-container" style="max-width: 800px; margin: 50px auto; padding: 0 20px;">
    <div style="background: #1e293b; padding: 30px; border-radius: 12px; border: 1px solid #334155; margin-bottom: 50px;">
        <h2 style="color: #f5c518; margin-bottom: 20px;">Contact Us</h2>
        <p style="color: #ccc; margin-bottom: 25px;">Have a question? Send us a message and we'll get back to you soon.</p>
        <form action="contact.php" method="post">
            <div style="margin-bottom: 15px;">
                <input type="text" name="name" required placeholder="Your Name" 
                       style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #444; background: #0f172a; color: white;">
            </div>
            <div style="margin-bottom: 15px;">
                <input type="email" name="email" required placeholder="Your Email" 
                       style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #444; background: #0f172a; color: white;">
            </div>
            <div style="margin-bottom: 20px;">
                <textarea name="message" required placeholder="How can we help you?" rows="5"
                          style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #444; background: #0f172a; color: white;"></textarea>
            </div>
            <button type="submit" name="submit" style="background: #f5c518; color: black; font-weight: bold; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; width: 100%;">
                Send Message
            </button>
        </form>
    </div>
    <hr style="border: 0; border-top: 1px solid #333; margin: 50px 0;">
    <div style="background: rgba(245,197,24,0.05); padding: 30px; border-radius: 12px; border: 1px solid #f5c518;">
        <h3 style="color: #f5c518; margin-bottom: 15px;">Check My Inquiries</h3>
        <p style="color: #ccc; font-size: 0.9rem; margin-bottom: 20px;">Enter your email to see replies from our Admin team.</p>
        
        <form action="contact.php" method="get" style="display: flex; gap: 10px;">
            <input type="email" name="check_email" required placeholder="Your email address..." 
                   style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid #444; background: #0f172a; color: white;">
            <button type="submit" style="background: #f5c518; color: black; font-weight: bold; border: none; padding: 0 20px; border-radius: 8px; cursor: pointer;">
                Check
            </button>
        </form>
        <?php if (isset($user_messages)): ?>
            <div style="margin-top: 30px;">
                <?php if (empty($user_messages)): ?>
                    <p style="color: #ff4444;">No messages found for this email.</p>
                <?php else: ?>
                    <?php foreach ($user_messages as $m): ?>
                        <div style="background: #0f172a; padding: 15px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid #f5c518;">
                            <p style="font-size: 0.8rem; color: #64748b;"><?= date('d/m/Y', strtotime($m['created_at'])) ?></p>
                            <p style="color: white; margin-top: 5px;"><strong>Me:</strong> <?= htmlspecialchars($m['message']) ?></p>
                            <?php if ($m['admin_reply']): ?>
                                <div style="margin-top: 10px; padding: 10px; background: rgba(245,197,24,0.1); border-radius: 5px;">
                                    <strong style="color: #f5c518;">Admin Reply:</strong>
                                    <p style="color: #eee; margin-top: 5px;"><?= htmlspecialchars($m['admin_reply']) ?></p>
                                </div>
                            <?php else: ?>
                                <p style="color: #64748b; font-size: 0.85rem; font-style: italic; margin-top: 5px;">Status: Waiting for response...</p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>