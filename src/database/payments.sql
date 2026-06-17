-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Εξυπηρετητής: mysql:3306
-- Χρόνος δημιουργίας: 14 Ιουν 2026 στις 18:01:35
-- Έκδοση διακομιστή: 8.0.39
-- Έκδοση PHP: 8.2.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Βάση δεδομένων: `payments`
--

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `api_keys`
--

CREATE TABLE `api_keys` (
  `id` int NOT NULL,
  `merchant_id` int NOT NULL,
  `token` varchar(128) NOT NULL,
  `active` tinyint NOT NULL DEFAULT '0',
  `valid_until` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `api_keys`
--

INSERT INTO `api_keys` (`id`, `merchant_id`, `token`, `active`, `valid_until`) VALUES
(1, 1, '12312385851414', 1, '2026-06-30 23:59:59'),
(2, 2, '82828131312512', 1, NULL),
(3, 1, '858181081803190', 0, '2026-06-01 23:59:59');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `merchants`
--

CREATE TABLE `merchants` (
  `id` int NOT NULL,
  `email` varchar(128) NOT NULL,
  `psp` enum('fake_stripe','fake_paypal') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `merchants`
--

INSERT INTO `merchants` (`id`, `email`, `psp`) VALUES
(1, 'stripe_tester@test.com', 'fake_stripe'),
(2, 'paypal_tester@test.com', 'fake_paypal');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `paypal_test_accounts`
--

CREATE TABLE `paypal_test_accounts` (
  `id` int NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `paypal_test_accounts`
--

INSERT INTO `paypal_test_accounts` (`id`, `email`, `password`) VALUES
(1, 'test@gmail.com', '$2y$10$Ar82zpBCpjg90LeFtDk6UetvnPhFo/D3rx8BaXPOizY2kJqvC1xWy'),
(2, 'test@hotmail.com', '$2y$10$Ar82zpBCpjg90LeFtDk6UetvnPhFo/D3rx8BaXPOizY2kJqvC1xWy');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `stripe_test_cards`
--

CREATE TABLE `stripe_test_cards` (
  `id` int NOT NULL,
  `card_number` varchar(16) NOT NULL,
  `expiry` varchar(5) NOT NULL,
  `cvv` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `stripe_test_cards`
--

INSERT INTO `stripe_test_cards` (`id`, `card_number`, `expiry`, `cvv`) VALUES
(1, '1111111111111111', '07/31', '123'),
(2, '8888888888888888', '12/28', '888');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `transactions`
--

CREATE TABLE `transactions` (
  `id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `psp` enum('fake_stripe','fake_paypal') NOT NULL,
  `merchant_id` int NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL,
  `transaction_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Ευρετήρια για άχρηστους πίνακες
--

--
-- Ευρετήρια για πίνακα `api_keys`
--
ALTER TABLE `api_keys`
  ADD PRIMARY KEY (`id`),
  ADD KEY `api_keys_merchant_id_fk` (`merchant_id`);

--
-- Ευρετήρια για πίνακα `merchants`
--
ALTER TABLE `merchants`
  ADD PRIMARY KEY (`id`);

--
-- Ευρετήρια για πίνακα `paypal_test_accounts`
--
ALTER TABLE `paypal_test_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_unique_idx` (`email`);

--
-- Ευρετήρια για πίνακα `stripe_test_cards`
--
ALTER TABLE `stripe_test_cards`
  ADD PRIMARY KEY (`id`);

--
-- Ευρετήρια για πίνακα `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `merchant_id_fk` (`merchant_id`);

--
-- AUTO_INCREMENT για άχρηστους πίνακες
--

--
-- AUTO_INCREMENT για πίνακα `api_keys`
--
ALTER TABLE `api_keys`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT για πίνακα `merchants`
--
ALTER TABLE `merchants`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT για πίνακα `paypal_test_accounts`
--
ALTER TABLE `paypal_test_accounts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT για πίνακα `stripe_test_cards`
--
ALTER TABLE `stripe_test_cards`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT για πίνακα `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Περιορισμοί για άχρηστους πίνακες
--

--
-- Περιορισμοί για πίνακα `api_keys`
--
ALTER TABLE `api_keys`
  ADD CONSTRAINT `api_keys_merchant_id_fk` FOREIGN KEY (`merchant_id`) REFERENCES `merchants` (`id`) ON DELETE CASCADE;

--
-- Περιορισμοί για πίνακα `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `merchant_id_fk` FOREIGN KEY (`merchant_id`) REFERENCES `merchants` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
