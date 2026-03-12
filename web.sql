-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th9 13, 2024 lúc 05:42 AM
-- Phiên bản máy phục vụ: 10.4.27-MariaDB
-- Phiên bản PHP: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `web`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `account`
--

CREATE TABLE `account` (
  `trangthai` varchar(10) DEFAULT NULL,
  `email` varchar(265) NOT NULL,
  `password` varchar(256) DEFAULT NULL,
  `iconAdress` varchar(256) DEFAULT NULL,
  `customerID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `account`
--

INSERT INTO `account` (`trangthai`, `email`, `password`, `iconAdress`, `customerID`) VALUES
('admin', 'admin@gmail.com', '123456789', '', 1),
('customer', 'anh@gmail.com', '123456789', '', 2),
('customer', 'linh@gmail.com', '123456789', '', 3);



-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `customer`
--

CREATE TABLE `customer` (
  `customerID` int(11) NOT NULL,
  `FullName` varchar(256) DEFAULT NULL,
  `phone` varchar(10) DEFAULT NULL,
  `address` varchar(256) DEFAULT NULL,
  `city` varchar(4000) DEFAULT NULL,
  `bird_day` date DEFAULT NULL,
  `creadit` varchar(256) DEFAULT NULL,
  `iconAdress` varchar(256) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `customer`
--

INSERT INTO `customer` (`customerID`, `FullName`, `phone`, `address`, `city`, `bird_day`, `creadit`, `iconAdress`) VALUES
(1, 'Tran Le Quoc Anh', '0904219416', '123 Tran Hung Dao', 'Ho Chi Minh (City)', '2003-01-15', '1234-5678-9012-3456', '');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orderdetails`
--

CREATE TABLE `orderdetails` (
  `orderdetailsID` int(11) NOT NULL,
  `orderID` int(11) DEFAULT NULL,
  `productID` int(11) DEFAULT NULL,
  `quantityOrdered` int(11) DEFAULT NULL,
  `priceEach` decimal(10,2) DEFAULT NULL,
  `orderLineNumber` varchar(256) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orderdetails`
--

INSERT INTO `orderdetails` (`orderdetailsID`, `orderID`, `productID`, `quantityOrdered`, `priceEach`, `orderLineNumber`) VALUES
(1, 1, 1, 2, '159.00', 'gold'),
(2, 1, 6, 1, '359.00', 'black'),
(3, 1, 8, 1, '379.00', 'purple'),
(4, 2, 7, 1, '469.00', 'white'),
(5, 6, 1, 2, '159.00', 'red'),
(6, 6, 4, 1, '269.00', 'red'),
(7, 6, 2, 1, '219.00', 'white'),
(11, 8, 1, 2, '159.00', 'red'),
(12, 8, 4, 1, '269.00', 'red'),
(13, 8, 2, 1, '219.00', 'white'),
(14, 9, 22, 1, '979.00', 'darkPurple'),
(16, 11, 27, 2, '659.00', 'purple'),
(17, 11, 2, 1, '219.00', 'white'),
(18, 11, 11, 1, '429.00', 'red');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `OrderID` int(11) NOT NULL,
  `OrderDate` datetime DEFAULT NULL,
  `status` varchar(10) DEFAULT NULL,
  `customerID` int(11) NOT NULL,
  `comments` text DEFAULT NULL,
  `city` varchar(256) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`OrderID`, `OrderDate`, `status`, `customerID`, `comments`, `city`) VALUES
(1, '2023-05-14 09:00:00', 'to Ship', 1, 'Please deliver to the front door.', 'New York'),
(2, '2022-05-14 08:00:00', 'completed', 1, 'Please deliver to the front door.', 'Ho Noi (Capital)'),
(3, '2021-05-14 11:00:00', 'completed', 2, 'Please deliver to the front door.', 'New York'),
(6, '2023-05-16 03:17:22', 'to Ship', 1, 'Please deliver to the front door.', 'An Giang'),
(8, '2023-05-16 03:27:43', 'to Ship', 1, 'Please deliver to the front door.', 'Ben Tre'),
(9, '2023-05-16 09:12:51', 'to Ship', 5, 'Please deliver to the front door.', 'Ho Chi Minh (City)'),
(10, '2023-05-16 09:27:15', 'to Ship', 5, 'Please deliver to the front door.', 'An Giang'),
(11, '2023-07-02 14:19:09', 'to Ship', 1, 'Please deliver to the front door.', 'An Giang');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product`
--

CREATE TABLE `product` (
  `productID` int(11) NOT NULL,
  `NameProduct` varchar(256) DEFAULT NULL,
  `type` varchar(256) DEFAULT NULL,
  `status` varchar(256) DEFAULT NULL,
  `productDescription` text DEFAULT NULL,
  `quantityInStock` smallint(6) NOT NULL,
  `buyPrice` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `product`
--

INSERT INTO `product` (`productID`, `NameProduct`, `type`, `status`, `productDescription`, `quantityInStock`, `buyPrice`) VALUES
(1, 'Iphone 11', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\8Series\\8_1.png', 10, '159.00'),
(2, 'Iphone 11 Pro', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\8Series\\8_Plus_1.png', 15, '200.00'),
(3, 'Iphone 11 Pro Max', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\XSeries\\X_1.png', 20, '222.00'),
(4, 'Iphone 12', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\XSeries\\XR_1.png', 25, '269.00'),
(5, 'Iphone 12 Pro ', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\XSeries\\XS_1.png', 30, '299.00'),
(6, 'Iphone 12 Pro Max', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\XSeries\\XSMax_1.png', 25, '333.00'),
(7, 'Iphone 13', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\Se\\SE_1.png', 40, '339.00'),
(8, 'Iphone 13 Mini', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\11Series\\11_1.png', 35, '399.00'),
(9, 'Iphone 13 Pro', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\11Series\\11_Pro_1.png', 30, '444.00'),
(10, 'Iphone 13 Pro Max', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\11Series\\11_ProMax_1.png', 45, '500.00'),
(11, 'Iphone 14', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\12Series\\12_1.png', 55, '439.00'),
(12, 'Iphone 14 Plus', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\12Series\\12_Mini_1.png', 55, '499.00'),
(13, 'Iphone 14 Pro', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\12Series\\12_Pro_1.png', 55, '555.00'),
(14, 'Iphone 14 Pro Max', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\12Series\\12_ProMax_1.png', 55, '677.00'),
(15, 'Iphone 15', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\13Series\\13_1.png', 55, '629.00'),
(16, 'Iphone 15 Plus', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\13Series\\13_Mini_1.png', 55, '699.00'),
(17, 'Iphone 15 Pro', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\13Series\\13_Pro_1.png', 55, '788.00'),
(18, 'Iphone 15 Pro Max', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\13Series\\13_ProMax_1.png', 55, '888.00'),
(19, 'Iphone 16', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\14Series\\14_1.png', 55, '766.00'),
(20, 'Iphone 16 Plus', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\14Series\\14_Plus_1.png', 55, '799.00'),
(21, 'Iphone 16 Pro', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\14Series\\14_Pro_1.png', 55, '889.00'),
(22, 'Iphone 16 Pro Max', 'Iphone', 'In Stock', 'assets\\images\\products\\IPhone\\14Series\\14_Pro_Max_1.png', 55, '989.00'),
(23, 'Ipad Mini 3', 'Ipad', 'In Stock', 'assets\\images\\products\\IPad\\Ipadmini\\ipad_mini_2_1.png', 15, '119.00'),
(24, 'Ipad Mini 4', 'Ipad', 'In Stock', 'assets\\images\\products\\IPad\\Ipadmini\\ipad_mini_3_1.png', 20, '159.00'),
(25, 'Ipad Mini 5', 'Ipad', 'In Stock', 'assets\\images\\products\\IPad\\Ipadmini\\ipad_mini_4_1.png', 25, '269.00'),
(26, 'Ipad Mini 6', 'Ipad', 'In Stock', 'assets\\images\\products\\IPad\\Ipadmini\\ipad_mini_5_1.png', 20, '429.00'),
(27, 'Ipad Mini 7', 'Ipad', 'In Stock', 'assets\\images\\products\\IPad\\Ipadmini\\Ipad_mini_6_1.png', 10, '659.00'),
(28, 'Ipad Air 3', 'Ipad', 'In Stock', 'assets\\images\\products\\IPad\\IpadAir\\Ipad_air_2_1.png', 30, '489.00'),
(29, 'Ipad Air 4', 'Ipad', 'In Stock', 'assets\\images\\products\\IPad\\IpadAir\\Ipad_air_3_1.png', 25, '619.00'),
(30, 'Ipad Air 5', 'Ipad', 'In Stock', 'assets\\images\\products\\IPad\\IpadAir\\Ipad_air_4_1.png', 35, '829.00'),
(31, 'Ipad Air 6', 'Ipad', 'In Stock', 'assets\\images\\products\\IPad\\IpadAir\\Ipad_air_5_1.png', 40, '949.00'),
(32, 'Ipad Pro M1 12.9 Inch', 'Ipad', 'In Stock', 'assets\\images\\products\\IPad\\IpadPro\\Ipad_M1_11Inch_1.png', 45, '1059.00'),
(33, 'Ipad Pro M2 12.9 Inch ', 'Ipad', 'In Stock', 'assets\\images\\products\\IPad\\IpadPro\\Ipad_M1_12.9Inch_1.png', 25, '1159.00'),
(34, 'Ipad Pro M4 13 Inch', 'Ipad', 'In Stock', 'assets\\images\\products\\IPad\\IpadPro\\Ipad_M2_11Inch_1.png', 15, '1299.00'),
(35, 'Ipad Pro M4 11 Inch', 'Ipad', 'In Stock', 'assets\\images\\products\\IPad\\IpadPro\\Ipad_M2_12.9Inch_1.png', 55, '1399.00'),
(36, 'Macbook Air 2020', 'MacBook', 'In Stock', 'assets\\images\\products\\Macbook\\MacbookAir\\macbook-air-2018_1.png', 15, '959.00'),
(37, 'Macbook Air 2022', 'MacBook', 'In Stock', 'assets\\images\\products\\Macbook\\MacbookAir\\macbook-air-2019_1.png', 35, '1049.00'),
(38, 'Macbook Air 2023', 'MacBook', 'In Stock', 'assets\\images\\products\\Macbook\\MacbookAir\\macbook-air-2020_1.png', 45, '1279.00'),
(39, 'Macbook Air 2024', 'MacBook', 'In Stock', 'assets\\images\\products\\Macbook\\MacbookAir\\macbook-air-2022_1.png', 25, '1359.00'),
(40, 'Macbook Pro 2021', 'MacBook', 'In Stock', 'assets\\images\\products\\Macbook\\MacbookPro\\macbook-pro-2019_1.png', 35, '1429.00'),
(41, 'Macbook Pro 2022', 'MacBook', 'In Stock', 'assets\\images\\products\\Macbook\\MacbookPro\\macbook-pro-2021_1.png', 65, '1569.00'),
(42, 'Macbook Pro 2023 14 Inch', 'MacBook', 'In Stock', 'assets\\images\\products\\Macbook\\MacbookPro\\macbook-pro-2022_1.png', 45, '1699.00'),
(43, 'Macbook Pro 2023 16 Inch', 'MacBook', 'In Stock', 'assets\\images\\products\\Macbook\\MacbookPro\\Macbook_Pro_2023_14Inch_1.png', 35, '1879.00'),
(44, 'Macbook Pro 2024 14.2 Inch', 'MacBook', 'In Stock', 'assets\\images\\products\\Macbook\\MacbookPro\\Macbook_Pro_2023_16Inch_1.png', 45, '2009.00'),
(45, 'Apple Watch S4', 'Apple Watch', 'Out of Stock', 'assets\\images\\products\\Apple_Watch\\Series_3\\Apple_Watch_S3_1.png', 0, '299.00'),
(46, 'Apple Watch S6', 'Apple Watch', 'In Stock', 'assets\\images\\products\\Apple_Watch\\Series_4\\Apple_Watch_S4_1.png', 10, '378.00'),
(47, 'Apple Watch S7', 'Apple Watch', 'In Stock', 'assets\\images\\products\\Apple_Watch\\Series_6\\Apple_Watch_S6_1.png', 25, '444.00'),
(48, 'Apple Watch S8', 'Apple Watch', 'In Stock', 'assets\\images\\products\\Apple_Watch\\Series_7\\Apple_Watch_S7_1.png', 15, '549.00'),
(49, 'Apple Watch SE', 'Apple Watch', 'In Stock', 'assets\\images\\products\\Apple_Watch\\Series_8\\Apple_Watch_S8_1.png', 35, '667.00'),
(50, 'Apple Watch Ultra', 'Apple Watch', 'In Stock', 'assets\\images\\products\\Apple_Watch\\SE\\Apple_Watch_SE_1.png', 40, '859.00'),
(51, 'Apple Watch Ultra 2', 'Apple Watch', 'In Stock', 'assets\\images\\products\\Apple_Watch\\Ultra\\Apple_Watch_Ultra_1.png', 30, '899.00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `productlines`
--

CREATE TABLE `productlines` (
  `productLine` int(11) NOT NULL,
  `productID` int(11) NOT NULL,
  `textDescription` varchar(4000) DEFAULT NULL,
  `htmlDescription` text DEFAULT NULL,
  `img_address` varchar(1000) DEFAULT NULL,
  `color` varchar(256) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `productlines`
--

INSERT INTO `productlines` (`productLine`, `productID`, `textDescription`, `htmlDescription`, `img_address`, `color`) VALUES
(1, 1, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 8 is one of the most popular products in Iphone 8 series, and it has a lot of upgrades compared to its predecessor. Moreover, Iphone 8 is built with new meterial.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Touch-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 4.7″ | LCD Retina </li>\r\n                                    <li><span>Resolution:</span>HD+ </li>\r\n                                    <li><span>Processor:</span> A11 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 2 GB </li>\r\n                                    <li><span>Battery:</span> 1898mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n', 'assets\\images\\products\\IPhone\\8Series\\8_0.png\r\n', ''),
(2, 1, '', '', 'assets\\images\\products\\IPhone\\8Series\\8_1.png\r\n', 'red'),
(3, 1, '', '', 'assets\\images\\products\\IPhone\\8Series\\8_2.png\r\n', 'gold'),
(4, 1, '', '', 'assets\\images\\products\\IPhone\\8Series\\8_3.png\r\n', 'white'),
(5, 1, '', '', 'assets\\images\\products\\IPhone\\8Series\\8_4.png', 'black'),
(6, 2, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 8 Plus is one of the most popular products in Iphone 8 series, and it has a lot of upgrades compared to its predecessor. Moreover, Iphone 8 is built with new meterial.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Touch-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 5.5″ | LCD Retina </li>\r\n                                    <li><span>Resolution:</span>HD+ </li>\r\n                                    <li><span>Processor:</span> A11 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 2 GB </li>\r\n                                    <li><span>Battery:</span> 2869mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n\r\n', 'assets\\images\\products\\IPhone\\8Series\\8_Plus_0.png\r\n', ''),
(7, 2, '', '', 'assets\\images\\products\\IPhone\\8Series\\8_Plus_1.png\r\n', 'white'),
(8, 2, '', '', 'assets\\images\\products\\IPhone\\8Series\\8_Plus_2.png\r\n', 'black'),
(9, 2, '', '', 'assets\\images\\products\\IPhone\\8Series\\8_Plus_3.png\r\n', 'gold'),
(10, 2, '', '', 'assets\\images\\products\\IPhone\\8Series\\8_Plus_4.png', 'red'),
(11, 3, '', ' <div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone X is one of the most popular products in Iphone X series, and it has a lot of upgrades compared to its predecessor. Moreover, Iphone X has new design.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 5.8″ | Super Retina OLED</li>\r\n                                    <li><span>Resolution:</span>Full HD </li>\r\n                                    <li><span>Processor:</span> A12 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 3 GB </li>\r\n                                    <li><span>Battery:</span> 2716 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n            </div>\r\n\r\n', 'assets\\images\\products\\IPhone\\XSeries\\X_0.png\r\n', ''),
(12, 3, '', '', 'assets\\images\\products\\IPhone\\XSeries\\X_1.png\r\n', 'black'),
(13, 3, '', '', 'assets\\images\\products\\IPhone\\XSeries\\X_2.png', 'white'),
(14, 4, '', ' <div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone XR is one of the most popular products in Iphone X series, and it has a lot of upgrades compared to its predecessor. Moreover, Iphone X has new design.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.2″ | Super Retina OLED</li>\r\n                                    <li><span>Resolution:</span>Full HD </li>\r\n                                    <li><span>Processor:</span> A12 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 3 GB </li>\r\n                                    <li><span>Battery:</span> 2716 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n            </div>\r\n\r\n', 'assets\\images\\products\\IPhone\\XSeries\\XR_1.png\r\n', 'black'),
(15, 4, '', '', 'assets\\images\\products\\IPhone\\XSeries\\XR_2.png\r\n', 'skyBlue	'),
(16, 4, '', '', 'assets\\images\\products\\IPhone\\XSeries\\XR_3.png\r\n', 'orange'),
(17, 4, '', '', 'assets\\images\\products\\IPhone\\XSeries\\XR_4.png\r\n', 'red'),
(18, 4, '', '', 'assets\\images\\products\\IPhone\\XSeries\\XR_5.png', 'white'),
(19, 4, '', '', 'assets\\images\\products\\IPhone\\XSeries\\XR_6.png', 'yellow'),
(20, 5, '', ' <div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone XS is one of the most popular products in Iphone X series, and it has a lot of upgrades compared to its predecessor. Moreover, Iphone X has new design.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.5″ | Super Retina OLED</li>\r\n                                    <li><span>Resolution:</span>Full HD </li>\r\n                                    <li><span>Processor:</span> A12 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 3 GB </li>\r\n                                    <li><span>Battery:</span> 3116 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n            </div>\r\n\r\n', 'assets\\images\\products\\IPhone\\XSeries\\XS_1.png\r\n', 'black'),
(21, 5, '', '', 'assets\\images\\products\\IPhone\\XSeries\\XS_2.png', 'gold'),
(22, 5, '', '', 'assets\\images\\products\\IPhone\\XSeries\\XS_3.png', 'white'),
(23, 6, '', ' <div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone XS Max is the most powerful in Iphone X series, and it has a lot of upgrades compared to its predecessor. Moreover, Iphone X has new design.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.5″ | Super Retina OLED</li>\r\n                                    <li><span>Resolution:</span>Full HD </li>\r\n                                    <li><span>Processor:</span> A12 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 3 GB </li>\r\n                                    <li><span>Battery:</span> 3416 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n            </div>\r\n\r\n', 'assets\\images\\products\\IPhone\\XSeries\\XSMax_1.png\r\n', 'black'),
(24, 6, '', '', 'assets\\images\\products\\IPhone\\XSeries\\XSMax_2.png\r\n', 'gold'),
(25, 6, '', '', 'assets\\images\\products\\IPhone\\XSeries\\XSMax_3.png', 'white'),
(26, 7, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone SE is the special edition Iphone, and it has a lot of upgrades compared to its predecessor. Although, it looks like Iphone 8 but it has powerful processor.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Touch-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 4.7″ | Liquid Retina </li>\r\n                                    <li><span>Resolution:</span>HD + </li>\r\n                                    <li><span>Processor:</span> A15 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 4 GB </li>\r\n                                    <li><span>Battery:</span> 2018 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n            </div>\r\n\r\n', 'assets\\images\\products\\IPhone\\Se\\SE_0.png\r\n', ''),
(27, 7, '', '', 'assets\\images\\products\\IPhone\\Se\\SE_1.png\r\n', 'red'),
(28, 7, '', '', 'assets\\images\\products\\IPhone\\Se\\SE_2.png\r\n', 'black'),
(29, 7, '', '', 'assets\\images\\products\\IPhone\\Se\\SE_3.png', 'white'),
(30, 8, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 11 is one of the most popular products in Iphone 11 series, and it has a lot of upgrades compared to its predecessor. Moreover, Iphone 11 has various colors to choose from.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main | Ultra Wide</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.1″ | OLED</li>\r\n                                    <li><span>Resolution:</span> Full HD</li>\r\n                                    <li><span>Processor:</span> A13 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 4 GB </li>\r\n                                    <li><span>Battery:</span> 2815 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n\r\n', 'assets\\images\\products\\IPhone\\11Series\\11_0.png\r\n', ''),
(31, 8, '', '', 'assets\\images\\products\\IPhone\\11Series\\11_1.png\r\n', 'black'),
(32, 8, '', '', 'assets\\images\\products\\IPhone\\11Series\\11_2.png\r\n', 'purple'),
(33, 8, '', '', 'assets\\images\\products\\IPhone\\11Series\\11_3.png\r\n', 'red'),
(34, 8, '', '', 'assets\\images\\products\\IPhone\\11Series\\11_4.png', 'yellow'),
(35, 9, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 11 Pro is one of the most popular products in Iphone 11 series, and it has a lot of upgrades compared to its predecessor.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main | Ultra Wide</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.1″ | OLED</li>\r\n                                    <li><span>Resolution:</span> Full HD</li>\r\n                                    <li><span>Processor:</span> A13 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 4 GB </li>\r\n                                    <li><span>Battery:</span> 3015 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n\r\n', 'assets\\images\\products\\IPhone\\11Series\\11_Pro_0.png\r\n', ''),
(36, 9, '', '', 'assets\\images\\products\\IPhone\\11Series\\11_Pro_1.png\r\n', 'black'),
(37, 9, '', '', 'assets\\images\\products\\IPhone\\11Series\\11_Pro_2.png\r\n', 'mossGreen'),
(38, 9, '', '', 'assets\\images\\products\\IPhone\\11Series\\11_Pro_3.png\r\n', 'gold'),
(39, 9, '', '', 'assets\\images\\products\\IPhone\\11Series\\11_Pro_4.png', 'white'),
(40, 10, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 11 Pro Max is one of the most popular products in Iphone 11 series, and it has a lot of upgrades compared to its predecessor.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main | Ultra Wide</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.1″ | OLED</li>\r\n                                    <li><span>Resolution:</span> Full HD</li>\r\n                                    <li><span>Processor:</span> A13 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 4 GB </li>\r\n                                    <li><span>Battery:</span> 3415 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n\r\n', 'assets\\images\\products\\IPhone\\11Series\\11_ProMax_0.png\r\n', ''),
(41, 10, '', '', 'assets\\images\\products\\IPhone\\11Series\\11_ProMax_1.png\r\n', 'black'),
(42, 10, '', '', 'assets\\images\\products\\IPhone\\11Series\\11_ProMax_2.png\r\n', 'mossGreen'),
(43, 10, '', '', 'assets\\images\\products\\IPhone\\11Series\\11_ProMax_3.png\r\n', 'gold'),
(44, 10, '', '', 'assets\\images\\products\\IPhone\\11Series\\11_ProMax_4.png', 'white'),
(45, 11, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 12 is one of the most popular products in Iphone 12 series, and it has a lot of upgrades compared to its predecessor. Moreover, Iphone 12 has various colors to choose from.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main | Ultra Wide</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.1″ | OLED</li>\r\n                                    <li><span>Resolution:</span> Full HD</li>\r\n                                    <li><span>Processor:</span> A14 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 4 GB </li>\r\n                                    <li><span>Battery:</span> 2815 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n\r\n', 'assets/images/products/IPhone/12Series/12_1.png', 'black'),
(46, 11, '', '', 'assets/images/products/IPhone/12Series/12_2.png', 'blue'),
(47, 11, '', '', 'assets/images/products/IPhone/12Series/12_3.png', 'green'),
(48, 11, '', '', 'assets/images/products/IPhone/12Series/12_4.png', 'purple'),
(49, 11, '', '', 'assets/images/products/IPhone/12Series/12_5.png', 'red'),
(50, 11, '', '', 'assets/images/products/IPhone/12Series/12_6.png', 'white'),
(51, 12, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 12 is one of the most popular products in Iphone 12 series, and it has a lot of upgrades compared to its predecessor. Moreover, Iphone 12 has various colors to choose from.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main | Ultra Wide</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.1″ | OLED</li>\r\n                                    <li><span>Resolution:</span> Full HD</li>\r\n                                    <li><span>Processor:</span> A14 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 4 GB </li>\r\n                                    <li><span>Battery:</span> 2815 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n\r\n', 'assets/images/products/IPhone/12Series/12_Mini_1.png', 'black'),
(52, 12, '', '', 'assets/images/products/IPhone/12Series/12_Mini_2.png', 'blue'),
(53, 12, '', '', 'assets/images/products/IPhone/12Series/12_Mini_3.png', 'green'),
(54, 12, '', '', 'assets/images/products/IPhone/12Series/12_Mini_4.png', 'purple'),
(55, 12, '', '', 'assets/images/products/IPhone/12Series/12_Mini_5.png', 'red'),
(56, 12, '', '', 'assets/images/products/IPhone/12Series/12_Mini_6.png', 'white'),
(57, 13, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 12 Pro is one of the most popular products in Iphone 12 series, and it has a lot of upgrades compared to its predecessor.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main | Ultra Wide</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.1″ | OLED</li>\r\n                                    <li><span>Resolution:</span> Full HD</li>\r\n                                    <li><span>Processor:</span> A14 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 4 GB </li>\r\n                                    <li><span>Battery:</span> 3117 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n\r\n', 'assets/images/products/IPhone/12Series/12_Pro_1.png', 'black'),
(58, 13, '', '', 'assets/images/products/IPhone/12Series/12_Pro_2.png', 'deepBlue'),
(59, 13, '', '', 'assets/images/products/IPhone/12Series/12_Pro_3.png', 'gold'),
(60, 13, '', '', 'assets/images/products/IPhone/12Series/12_Pro_4.png', 'white'),
(61, 14, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 12 Pro Max is the most powerful in Iphone 12 series, and it has a lot of upgrades compared to its predecessor.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main | Ultra Wide</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.1″ | OLED</li>\r\n                                    <li><span>Resolution:</span> Full HD</li>\r\n                                    <li><span>Processor:</span> A14 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 4 GB </li>\r\n                                    <li><span>Battery:</span> 3617 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n\r\n', 'assets/images/products/IPhone/12Series/12_ProMax_1.png', 'black'),
(62, 14, '', '', 'assets/images/products/IPhone/12Series/12_ProMax_2.png', 'deepBlue'),
(63, 14, '', '', 'assets/images/products/IPhone/12Series/12_ProMax_3.png', 'gold'),
(64, 14, '', '', 'assets/images/products/IPhone/12Series/12_ProMax_4.png', 'white'),
(65, 15, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 13 is one of the most popular products in Iphone 13 series, and it has a lot of upgrades compared to its predecessor. Moreover, Iphone 13 has new decoration on the camera cluster.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main | Ultra Wide</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.1″ | OLED</li>\r\n                                    <li><span>Resolution:</span>Full HD </li>\r\n                                    <li><span>Processor:</span> A15 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 4 GB </li>\r\n                                    <li><span>Battery:</span> 3095 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n\r\n', 'assets/images/products/IPhone/13Series/13_1.png', 'black'),
(66, 15, '', '', 'assets/images/products/IPhone/13Series/13_2.png', 'blue'),
(67, 15, '', '', 'assets/images/products/IPhone/13Series/13_3.png', 'mossGreen'),
(68, 15, '', '', 'assets/images/products/IPhone/13Series/13_4.png', 'pink'),
(69, 15, '', '', 'assets/images/products/IPhone/13Series/13_5.png', 'red'),
(70, 15, '', '', 'assets/images/products/IPhone/13Series/13_6.png', 'white'),
(71, 16, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 13 is one of the most popular products in Iphone 13 series, and it has a lot of upgrades compared to its predecessor. Moreover, Iphone 13 has new decoration on the camera cluster.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main | Ultra Wide</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.1″ | OLED</li>\r\n                                    <li><span>Resolution:</span>Full HD </li>\r\n                                    <li><span>Processor:</span> A15 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 4 GB </li>\r\n                                    <li><span>Battery:</span> 3095 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n', 'assets/images/products/IPhone/13Series/13_Mini_1.png', 'black'),
(72, 16, '', '', 'assets/images/products/IPhone/13Series/13_Mini_2.png', 'blue'),
(73, 16, '', '', 'assets/images/products/IPhone/13Series/13_Mini_3.png', 'pink'),
(74, 16, '', '', 'assets/images/products/IPhone/13Series/13_Mini_4.png', 'red'),
(75, 17, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 13 Pro is one of the most popular products in Iphone 13 series, and it has a lot of upgrades compared to its predecessor. Moreover, Iphone 13 Pro has new decoration on the camera cluster.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main | Ultra Wide</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.1″ | OLED</li>\r\n                                    <li><span>Resolution:</span>Full HD </li>\r\n                                    <li><span>Processor:</span> A15 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 4 GB </li>\r\n                                    <li><span>Battery:</span> 3095 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n\r\n', 'assets/images/products/IPhone/13Series/13_Pro_1.png', 'black'),
(76, 17, '', '', 'assets/images/products/IPhone/13Series/13_Pro_2.png', 'lightBlue');
INSERT INTO `productlines` (`productLine`, `productID`, `textDescription`, `htmlDescription`, `img_address`, `color`) VALUES
(77, 17, '', '', 'assets/images/products/IPhone/13Series/13_Pro_3.png', 'gold'),
(78, 17, '', '', 'assets/images/products/IPhone/13Series/13_Pro_4.png', 'mossGreen'),
(79, 17, '', '', 'assets/images/products/IPhone/13Series/13_Pro_5.png', 'white'),
(80, 18, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 13 Pro Max is one of the most popular products in Iphone 13 series, and it has a lot of upgrades compared to its predecessor. Moreover, Iphone 13 Pro Max has new decoration on the camera cluster.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main | Ultra Wide</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.1″ | OLED</li>\r\n                                    <li><span>Resolution:</span>Full HD </li>\r\n                                    <li><span>Processor:</span> A15 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 4 GB </li>\r\n                                    <li><span>Battery:</span> 3095 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n', 'assets/images/products/IPhone/13Series/13_ProMax_1.png', 'black'),
(81, 18, '', '', 'assets/images/products/IPhone/13Series/13_ProMax_2.png', 'lightBlue'),
(82, 18, '', '', 'assets/images/products/IPhone/13Series/13_ProMax_3.png', 'gold'),
(83, 18, '', '', 'assets/images/products/IPhone/13Series/13_ProMax_4.png', 'mossGreen'),
(84, 18, '', '', 'assets/images/products/IPhone/13Series/13_ProMax_5.png', 'white'),
(85, 19, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 14 is one of the most popular products in Iphone 14 series, and it has a lot of upgrades compared to its predecessor. Moreover, Iphone 14 has new screen technology.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main | Ultra Wide</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.1″ | OLED Super Retina XDR</li>\r\n                                    <li><span>Resolution:</span>Full HD </li>\r\n                                    <li><span>Processor:</span> A15 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 6 GB </li>\r\n                                    <li><span>Battery:</span> 3279 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n\r\n', 'assets/images/products/IPhone/14Series/14_0.png', ''),
(86, 19, '', '', 'assets/images/products/IPhone/14Series/14_1.png', 'black'),
(87, 19, '', '', 'assets/images/products/IPhone/14Series/14_2.png', 'lightBlue'),
(88, 19, '', '', 'assets/images/products/IPhone/14Series/14_3.png', 'purple'),
(89, 19, '', '', 'assets/images/products/IPhone/14Series/14_4.png', 'red'),
(90, 19, '', '', 'assets/images/products/IPhone/14Series/14_5.png', 'white'),
(91, 19, '', '', 'assets/images/products/IPhone/14Series/14_0.png', 'yellow'),
(92, 20, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 14 Plus is one of the most popular products in Iphone 14 series, and it has a lot of upgrades compared to its predecessor. Moreover, Iphone 14 Plus has new screen technology.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main | Ultra Wide</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.1″ | OLED Super Retina XDR</li>\r\n                                    <li><span>Resolution:</span>Full HD </li>\r\n                                    <li><span>Processor:</span> A15 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 6 GB </li>\r\n                                    <li><span>Battery:</span> 3279 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n\r\n', 'assets/images/products/IPhone/14Series/14_Plus_0.png', ''),
(93, 20, '', '', 'assets/images/products/IPhone/14Series/14_Plus_1.png ', 'black'),
(94, 20, '', '', 'assets/images/products/IPhone/14Series/14_Plus_2.png ', 'lightBlue'),
(95, 20, '', '', 'assets/images/products/IPhone/14Series/14_Plus_3.png ', 'purple'),
(96, 20, '', '', 'assets/images/products/IPhone/14Series/14_Plus_4.png ', 'red'),
(97, 20, '', '', 'assets/images/products/IPhone/14Series/14_Plus_5.png ', 'white'),
(98, 20, '', '', 'assets/images/products/IPhone/14Series/14_Plus_6.png ', 'yellow'),
(99, 21, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 14 Pro and 14 Pro Max have the highest performance in Iphone 14 series, and it has new Screen.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.7″ | OLED Super Retina XDR </li>\r\n                                    <li><span>Resolution:</span>Full HD </li>\r\n                                    <li><span>Processor:</span> A16 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 6 GB </li>\r\n                                    <li><span>Battery:</span> 3200 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n\r\n', 'assets/images/products/IPhone/14Series/14_Pro_0.png', ''),
(100, 21, '', '', 'assets/images/products/IPhone/14Series/14_Pro_1.png', 'black'),
(101, 21, '', '', 'assets/images/products/IPhone/14Series/14_Pro_2.png', 'darkPurple'),
(102, 21, '', '', 'assets/images/products/IPhone/14Series/14_Pro_3.png', 'white'),
(103, 21, '', '', 'assets/images/products/IPhone/14Series/14_Pro_4.png', 'gold'),
(104, 22, '', '<div class=\"single-block\">\r\n                    <div class=\"row\">\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body custom-responsive-margin\">\r\n                                <h4>Details</h4>\r\n                                <p>Iphone 14 Pro and 14 Pro Max have the highest performance in Iphone 14 series, and it has new Screen.</p>\r\n                                <h4>Features</h4>\r\n                                <ul class=\"features\">\r\n                                    <li>Advanced dual-camera system </br>12MP Main</li>\r\n                                    <li>Action mode smooths out shaky handheld videos</li>\r\n                                    <li>Emergency SOS via satellite 6</li>\r\n                                    <li>Superfast 5G cellular 5</li>\r\n                                    <li>Face-ID</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-lg-6 col-12\">\r\n                            <div class=\"info-body\">\r\n                                <h4>Specifications</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Display:</span> 6.7″ | OLED Super Retina XDR </li>\r\n                                    <li><span>Resolution:</span>Full HD </li>\r\n                                    <li><span>Processor:</span> A16 Bionic chip </li>\r\n                                    <li><span>Ram:</span> 6 GB </li>\r\n                                    <li><span>Battery:</span> 4.323 mAh </li>\r\n                                    <li><span>Manufacturer:</span> Apple, USA</li>\r\n                                </ul>\r\n                                <h4>Shipping Options:</h4>\r\n                                <ul class=\"normal-list\">\r\n                                    <li><span>Courier:</span> 2 - 4 days, $22.50</li>\r\n                                    <li><span>Local Shipping:</span> up to one week, $10.00</li>\r\n                                    <li><span>UPS Ground Shipping:</span> 4 - 6 days, $18.00</li>\r\n                                    <li><span>Unishop Global Export:</span> 3 - 4 days, $25.00</li>\r\n                                </ul>\r\n                            </div>\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n\r\n', 'assets/images/products/IPhone/14Series/14_Pro_Max_0.png', ''),
(105, 22, '', '', 'assets/images/products/IPhone/14Series/14_Pro_Max_1.png', 'black'),
(106, 22, '', '', 'assets/images/products/IPhone/14Series/14_Pro_Max_2.png', 'darkPurple'),
(107, 22, '', '', 'assets/images/products/IPhone/14Series/14_Pro_Max_3.png', 'white'),
(108, 22, '', '', 'assets/images/products/IPhone/14Series/14_Pro_Max_4.png', 'gold'),
(109, 23, '', '', 'assets/images/products/IPad/Ipadmini/ipad_mini_2_1.png', 'white'),
(110, 23, '', '', 'assets/images/products/IPad/Ipadmini/ipad_mini_2_2.png', 'black'),
(111, 24, '', '', ' assets/images/products/IPad/Ipadmini/ipad_mini_3_1.png', 'gold'),
(112, 24, '', '', ' assets/images/products/IPad/Ipadmini/ipad_mini_3_2.png', 'white'),
(113, 24, '', '', ' assets/images/products/IPad/Ipadmini/ipad_mini_3_3.png', 'grey'),
(114, 25, '', '', ' assets/images/products/IPad/Ipadmini/ipad_mini_4_1.png', 'gold'),
(115, 25, '', '', ' assets/images/products/IPad/Ipadmini/ipad_mini_4_2.png', 'grey'),
(116, 25, '', '', ' assets/images/products/IPad/Ipadmini/ipad_mini_4_3.png', 'white'),
(117, 26, '', '', ' assets/images/products/IPad/Ipadmini/ipad_mini_5_0.png', ''),
(118, 26, '', '', ' assets/images/products/IPad/Ipadmini/ipad_mini_5_1.png', 'black'),
(119, 26, '', '', ' assets/images/products/IPad/Ipadmini/ipad_mini_5_2.png', 'white'),
(120, 26, '', '', ' assets/images/products/IPad/Ipadmini/ipad_mini_5_3.png', 'gold'),
(121, 27, '', '', ' assets/images/products/IPad/Ipadmini/Ipad_mini_6_0.png', ''),
(122, 27, '', '', ' assets/images/products/IPad/Ipadmini/Ipad_mini_6_1.png', 'black'),
(123, 27, '', '', ' assets/images/products/IPad/Ipadmini/Ipad_mini_6_2.png', 'purple'),
(124, 27, '', '', ' assets/images/products/IPad/Ipadmini/Ipad_mini_6_3.png', 'pink'),
(125, 27, '', '', ' assets/images/products/IPad/Ipadmini/Ipad_mini_6_4.png', 'white'),
(126, 28, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_2_0.png', ''),
(127, 28, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_2_1.png', 'white'),
(128, 28, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_2_2.png', 'grey'),
(129, 28, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_2_3.png', 'gold'),
(130, 29, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_3_0.png', ''),
(131, 29, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_3_1.png', 'white'),
(132, 29, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_3_2.png', 'gold'),
(133, 29, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_3_3.png', 'black'),
(134, 30, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_4_0.png', ''),
(135, 30, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_4_1.png', 'green'),
(136, 30, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_4_2.png', 'pink'),
(137, 30, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_4_3.png', 'white'),
(138, 30, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_4_4.png', 'black'),
(139, 30, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_4_5.png', 'lightBlue'),
(140, 31, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_5_0.png', ''),
(141, 31, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_5_1.png', 'white'),
(142, 31, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_5_2.png', 'lightBlue'),
(143, 31, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_5_3.png', 'purple'),
(144, 31, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_5_4.png', 'pink'),
(145, 31, '', '', ' assets/images/products/IPad/IpadAir/Ipad_air_5_5.png', 'black'),
(146, 32, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M1_11Inch_0.png', ''),
(147, 32, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M1_11Inch_1.png', ''),
(148, 32, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M1_11Inch_2.png', 'white'),
(149, 32, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M1_11Inch_3.png', 'black'),
(150, 33, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M1_12.9Inch_0.png', ''),
(151, 33, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M1_12.9Inch_1.png ', ''),
(152, 33, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M1_12.9Inch_2.png ', 'white'),
(153, 33, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M1_12.9Inch_3.png ', 'black'),
(154, 34, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M2_11Inch_0.png', ''),
(155, 34, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M2_11Inch_1.png', ''),
(156, 34, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M2_11Inch_2.png', 'black'),
(157, 34, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M2_11Inch_3.png', 'white'),
(158, 35, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M2_12.9Inch_0.png', ''),
(159, 35, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M2_12.9Inch_1.png', ''),
(160, 35, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M2_12.9Inch_2.png', 'black'),
(161, 35, '', '', ' assets/images/products/IPad/IpadPro/Ipad_M2_12.9Inch_3.png', 'white'),
(162, 36, '', '', ' assets/images/products/Macbook/MacbookAir/macbook-air-2018_1.png', 'grey'),
(163, 36, '', '', ' assets/images/products/Macbook/MacbookAir/macbook-air-2018_2.png', 'gold'),
(164, 36, '', '', ' assets/images/products/Macbook/MacbookAir/macbook-air-2018_3.png', 'white'),
(165, 37, '', '', ' assets/images/products/Macbook/MacbookAir/macbook-air-2019_1.png', 'grey'),
(166, 37, '', '', ' assets/images/products/Macbook/MacbookAir/macbook-air-2019_2.png', 'gold'),
(167, 37, '', '', ' assets/images/products/Macbook/MacbookAir/macbook-air-2019_3.png', 'white'),
(168, 38, '', '', ' assets/images/products/Macbook/MacbookAir/macbook-air-2020_1.png', 'white'),
(169, 38, '', '', ' assets/images/products/Macbook/MacbookAir/macbook-air-2020_2.png', 'grey'),
(170, 38, '', '', ' assets/images/products/Macbook/MacbookAir/macbook-air-2020_3.png', 'gold'),
(171, 39, '', '', ' assets/images/products/Macbook/MacbookAir/macbook-air-2022_1.png', 'deepBlue'),
(172, 39, '', '', ' assets/images/products/Macbook/MacbookAir/macbook-air-2022_2.png', 'gold'),
(173, 39, '', '', ' assets/images/products/Macbook/MacbookAir/macbook-air-2022_3.png', 'white'),
(174, 39, '', '', ' assets/images/products/Macbook/MacbookAir/macbook-air-2022_4.png', 'purple'),
(175, 40, '', '', ' assets/images/products/Macbook/MacbookPro/macbook-pro-2019_1.png', 'grey'),
(176, 40, '', '', ' assets/images/products/Macbook/MacbookPro/macbook-pro-2019_2.png', 'white'),
(177, 41, '', '', ' assets/images/products/Macbook/MacbookPro/macbook-pro-2021_1.png', 'white'),
(178, 41, '', '', ' assets/images/products/Macbook/MacbookPro/macbook-pro-2021_2.png', 'grey'),
(179, 42, '', '', ' assets/images/products/Macbook/MacbookPro/macbook-pro-2022_0.png', ''),
(180, 42, '', '', ' assets/images/products/Macbook/MacbookPro/macbook-pro-2022_1.png', 'white'),
(181, 42, '', '', ' assets/images/products/Macbook/MacbookPro/macbook-pro-2022_2.png', 'grey'),
(182, 43, '', '', ' assets/images/products/Macbook/MacbookPro/Macbook_Pro_2023_14Inch_0.png', ''),
(183, 43, '', '', ' assets/images/products/Macbook/MacbookPro/Macbook_Pro_2023_14Inch_1.png', 'white'),
(184, 43, '', '', ' assets/images/products/Macbook/MacbookPro/Macbook_Pro_2023_14Inch_2.png', 'grey'),
(185, 44, '', '', ' assets/images/products/Macbook/MacbookPro/Macbook_Pro_2023_16Inch_0.png', ''),
(186, 44, '', '', ' assets/images/products/Macbook/MacbookPro/Macbook_Pro_2023_16Inch_1.png', 'white'),
(187, 44, '', '', ' assets/images/products/Macbook/MacbookPro/Macbook_Pro_2023_16Inch_2.png', 'grey'),
(188, 45, '', '', ' assets/images/products/Apple_Watch/Series_3/Apple_Watch_S3_0.png', ''),
(189, 45, '', '', ' assets/images/products/Apple_Watch/Series_3/Apple_Watch_S3_1.png', 'black'),
(190, 45, '', '', ' assets/images/products/Apple_Watch/Series_3/Apple_Watch_S3_2.png', 'white'),
(191, 46, '', '', ' assets/images/products/Apple_Watch/Series_4/Apple_Watch_S4_0.png', ''),
(192, 46, '', '', ' assets/images/products/Apple_Watch/Series_4/Apple_Watch_S4_1.png', 'black'),
(193, 46, '', '', ' assets/images/products/Apple_Watch/Series_4/Apple_Watch_S4_2.png', 'white'),
(194, 46, '', '', ' assets/images/products/Apple_Watch/Series_4/Apple_Watch_S4_3.png', 'gold'),
(195, 47, '', '', ' assets/images/products/Apple_Watch/Series_6/Apple_Watch_S6_0.png', ''),
(196, 47, '', '', ' assets/images/products/Apple_Watch/Series_6/Apple_Watch_S6_1.png', 'black'),
(197, 47, '', '', ' assets/images/products/Apple_Watch/Series_6/Apple_Watch_S6_2.png', 'gold'),
(198, 47, '', '', ' assets/images/products/Apple_Watch/Series_6/Apple_Watch_S6_3.png', 'white'),
(199, 47, '', '', ' assets/images/products/Apple_Watch/Series_6/Apple_Watch_S6_4.png', 'deepBlue'),
(200, 47, '', '', ' assets/images/products/Apple_Watch/Series_6/Apple_Watch_S6_5.png', 'red'),
(201, 48, '', '', ' assets/images/products/Apple_Watch/Series_7/Apple_Watch_S7_0.png', ''),
(202, 48, '', '', ' assets/images/products/Apple_Watch/Series_7/Apple_Watch_S7_1.png', 'red'),
(203, 48, '', '', ' assets/images/products/Apple_Watch/Series_7/Apple_Watch_S7_2.png', 'mossGreen'),
(204, 48, '', '', ' assets/images/products/Apple_Watch/Series_7/Apple_Watch_S7_3.png', 'black'),
(205, 48, '', '', ' assets/images/products/Apple_Watch/Series_7/Apple_Watch_S7_4.png', 'white'),
(206, 48, '', '', ' assets/images/products/Apple_Watch/Series_7/Apple_Watch_S7_5.png', 'lightBlue'),
(207, 49, '', '', ' assets/images/products/Apple_Watch/Series_8/Apple_Watch_S8_0.png', ''),
(208, 49, '', '', ' assets/images/products/Apple_Watch/Series_8/Apple_Watch_S8_1.png', 'white'),
(209, 49, '', '', ' assets/images/products/Apple_Watch/Series_8/Apple_Watch_S8_2.png', 'gold'),
(210, 49, '', '', ' assets/images/products/Apple_Watch/Series_8/Apple_Watch_S8_3.png', 'black'),
(211, 49, '', '', ' assets/images/products/Apple_Watch/Series_8/Apple_Watch_S8_4.png', 'red'),
(212, 50, '', '', ' assets/images/products/Apple_Watch/SE/Apple_Watch_SE_0.png', ''),
(213, 50, '', '', ' assets/images/products/Apple_Watch/SE/Apple_Watch_SE_1.png', 'ivory'),
(214, 50, '', '', ' assets/images/products/Apple_Watch/SE/Apple_Watch_SE_2.png', 'grey'),
(215, 50, '', '', ' assets/images/products/Apple_Watch/SE/Apple_Watch_SE_3.png', 'deepBlue'),
(216, 50, '', '', ' assets/images/products/Apple_Watch/SE/Apple_Watch_SE_4.png', 'gold'),
(217, 50, '', '', ' assets/images/products/Apple_Watch/SE/Apple_Watch_SE_5.png', 'white'),
(218, 50, '', '', ' assets/images/products/Apple_Watch/SE/Apple_Watch_SE_6.png', 'black'),
(219, 51, '', '', ' assets/images/products/Apple_Watch/Ultra/Apple_Watch_Ultra_0.png', ''),
(220, 51, '', '', ' assets/images/products/Apple_Watch/Ultra/Apple_Watch_Ultra_1.png', 'white'),
(221, 51, '', '', ' assets/images/products/Apple_Watch/Ultra/Apple_Watch_Ultra_2.png', 'orange'),
(222, 51, '', '', ' assets/images/products/Apple_Watch/Ultra/Apple_Watch_Ultra_3.png', 'black');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`email`,`customerID`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `customerID` (`customerID`);

--
-- Chỉ mục cho bảng `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customerID`),
  ADD UNIQUE KEY `customerID` (`customerID`);

--
-- Chỉ mục cho bảng `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD PRIMARY KEY (`orderdetailsID`),
  ADD KEY `productID` (`productID`),
  ADD KEY `FK_orderdetails_2` (`orderID`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`OrderID`,`customerID`),
  ADD UNIQUE KEY `OrderID` (`OrderID`),
  ADD KEY `FK_Orders` (`customerID`);

--
-- Chỉ mục cho bảng `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`productID`);

--
-- Chỉ mục cho bảng `productlines`
--
ALTER TABLE `productlines`
  ADD PRIMARY KEY (`productLine`),
  ADD UNIQUE KEY `productLine` (`productLine`),
  ADD KEY `FK_productlines` (`productID`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `account`
--
ALTER TABLE `account`
  MODIFY `customerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `orderdetails`
--
ALTER TABLE `orderdetails`
  MODIFY `orderdetailsID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `OrderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `product`
--
ALTER TABLE `product`
  MODIFY `productID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT cho bảng `productlines`
--
ALTER TABLE `productlines`
  MODIFY `productLine` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=227;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `customer`
--
ALTER TABLE `customer`
  ADD CONSTRAINT `fk_customer` FOREIGN KEY (`customerID`) REFERENCES `account` (`customerID`);

--
-- Các ràng buộc cho bảng `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD CONSTRAINT `FK_orderdetails_1` FOREIGN KEY (`productID`) REFERENCES `product` (`productID`),
  ADD CONSTRAINT `FK_orderdetails_2` FOREIGN KEY (`orderID`) REFERENCES `orders` (`OrderID`);

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `FK_Orders` FOREIGN KEY (`customerID`) REFERENCES `customer` (`customerID`);

--
-- Các ràng buộc cho bảng `productlines`
--
ALTER TABLE `productlines`
  ADD CONSTRAINT `FK_productlines` FOREIGN KEY (`productID`) REFERENCES `product` (`productID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;p
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
