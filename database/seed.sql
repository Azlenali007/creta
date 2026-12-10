-- Seed initial admin and demo games (SQLite / MySQL Compatible)
INSERT OR IGNORE INTO admins (id, username, email, password, role) VALUES 
(1, 'admin', 'admin@nexusgaming.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super Admin');

INSERT OR IGNORE INTO users (id, username, email, mobile, password, referral_code) VALUES 
(1, 'playerone', 'player@nexusgaming.com', '1234567890', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'NEXUS123');

INSERT OR IGNORE INTO wallets (id, user_id, balance, bonus_balance) VALUES 
(1, 1, 500.00, 50.00);

INSERT OR IGNORE INTO games (id, title, slug, category, description, thumbnail, is_featured, status) VALUES 
(1, 'Cyber Spin Slots', 'cyber-spin-slots', 'Slots', 'Futuristic neon slots with high multipliers and exciting bonus rounds.', '/public/assets/images/default-game.svg', 1, 1),
(2, 'Neon Blackjack 21', 'neon-blackjack-21', 'Cards', 'Classic casino blackjack with a cyberpunk aesthetic.', '/public/assets/images/default-game.svg', 1, 1),
(3, 'Lucky Dice Roller', 'lucky-dice-roller', 'Casual', 'Fast-paced dice rolling game for instant rewards.', '/public/assets/images/default-game.svg', 1, 1),
(4, 'Quantum Roulette', 'quantum-roulette', 'Table', 'High-tech roulette wheel with quantum multipliers.', '/public/assets/images/default-game.svg', 0, 1);

INSERT OR IGNORE INTO notifications (id, user_id, title, message) VALUES 
(1, NULL, 'Welcome to Nexus Gaming!', 'Get ready for an incredible gaming experience. Enjoy our secure platform and instant rewards.');
