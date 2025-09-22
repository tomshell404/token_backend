-- ==============================================
-- SAFE SEED DATA FOR trading_platform
-- ==============================================

-- Disable FK checks temporarily
SET FOREIGN_KEY_CHECKS = 0;

-- Clear existing data
DELETE FROM trades;
DELETE FROM orders;
DELETE FROM deposits_withdrawals;
DELETE FROM accounts;
DELETE FROM users;

SET FOREIGN_KEY_CHECKS = 1;

-- ==============================================
-- Insert Users
-- ==============================================
INSERT INTO users (id, username, email, password, created_at)
VALUES 
(1, 'testuser', 'test@example.com', 'hashed_password_123', NOW()),
(2, 'alice', 'alice@example.com', 'hashed_password_456', NOW());

-- ==============================================
-- Insert Accounts
-- ==============================================
INSERT INTO accounts (id, user_id, balance, total_deposited, total_withdrawn, total_profit, win_rate, total_trades, active_trades_count)
VALUES
(1, 1, 5000.00, 5000.00, 0.00, 250.00, 65.50, 12, 2),
(2, 2, 10000.00, 10000.00, 2000.00, 500.00, 70.00, 25, 1);

-- ==============================================
-- Insert Trades
-- ==============================================
INSERT INTO trades (id, user_id, symbol, type, amount, entry_price, exit_price, status, created_at, closed_at)
VALUES
(1, 1, 'BTC/USD', 'buy', 0.05, 25000.00, 26000.00, 'completed', NOW() - INTERVAL 2 DAY, NOW() - INTERVAL 1 DAY),
(2, 1, 'ETH/USD', 'sell', 1.00, 1800.00, NULL, 'active', NOW(), NULL),
(3, 2, 'AAPL', 'buy', 10, 150.00, 155.00, 'completed', NOW() - INTERVAL 5 DAY, NOW() - INTERVAL 4 DAY);

-- ==============================================
-- Insert Orders
-- ==============================================
INSERT INTO orders (id, trade_id, order_type, price, amount, status, created_at)
VALUES
(1, 1, 'market', 25000.00, 0.05, 'filled', NOW() - INTERVAL 2 DAY),
(2, 2, 'limit', 1750.00, 1.00, 'open', NOW()),
(3, 3, 'market', 150.00, 10, 'filled', NOW() - INTERVAL 5 DAY);

-- ==============================================
-- Insert Deposits & Withdrawals
-- ==============================================
INSERT INTO deposits_withdrawals (id, user_id, type, amount, status, created_at)
VALUES
(1, 1, 'deposit', 5000.00, 'completed', NOW() - INTERVAL 10 DAY),
(2, 2, 'deposit', 10000.00, 'completed', NOW() - INTERVAL 7 DAY),
(3, 2, 'withdrawal', 2000.00, 'completed', NOW() - INTERVAL 2 DAY);
