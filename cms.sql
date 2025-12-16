-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 30, 2021 at 08:55 PM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cms`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `cat_id` int(3) NOT NULL,
  `cat_title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`cat_id`, `cat_title`) VALUES
(1, 'MD Rakib'),
(2, 'PHP'),
(3, 'JAVA'),
(4, 'Bootstrap'),
(49, 'OOP');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(255) NOT NULL,
  `comment_post_id` int(3) NOT NULL,
  `comment_author` varchar(255) NOT NULL,
  `comment_email` varchar(255) NOT NULL,
  `comment_content` text NOT NULL,
  `comment_status` varchar(255) NOT NULL,
  `comment_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `comment_post_id`, `comment_author`, `comment_email`, `comment_content`, `comment_status`, `comment_date`) VALUES
(43, 43, 'MD rakib', 'kgiygjhgk', 'sl. Purus condimentum posuere nisi odio lobortis enim nascetur aliquet dui ante vitae augue consequat mattis felis iaculis urna, potenti nulla montes maecenas viverra nam curae lectus aenean tempus volutpat sociis', 'approve', '2021-01-15'),
(46, 45, 'MD rakib', 'rakibsdfdsfs', 'platea tempus nibh laoreet senectus donec vitae nec, diam euismod placerat suscipit gravida tellus class proin est leo ut, in massa cum metus taciti dis feugiat cubilia orci. Tincidunt tortor natoque taciti commodo eu per integer urna, torquent convallis ligula lacus pharetra senectus velit vitae, sapien blandit nisl hac maecenas mattis ac.', 'approve', '2021-01-17'),
(47, 44, 'MD rakib', 'sdfgs', 'fdgdgs', 'unapproved', '2021-01-18'),
(48, 44, 'MD rakib', 'sdfgs', 'fdgdgs', 'unapproved', '2021-01-18'),
(49, 44, 'MD rakib', 'sdfgs', 'fdgdgs', 'unapproved', '2021-01-18'),
(50, 44, 'MD rakib', 'sdfgs', 'fdgdgs', 'unapproved', '2021-01-18'),
(51, 44, 'MD rakib', 'sdfgs', 'fdgdgs', 'unapproved', '2021-01-18'),
(52, 44, 'MD rakib', 'sdfgs', 'fdgdgs', 'unapproved', '2021-01-18'),
(53, 44, 'MD rakib', 'sdfgs', 'fdgdgs', 'unapproved', '2021-01-18'),
(54, 44, 'MD rakib', 'sdfgs', 'fdgdgs', 'unapproved', '2021-01-18'),
(55, 53, 'fgfg', 'gdfgdf', 'fdgdfgdf', 'unapproved', '2021-01-23');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `post_id` int(3) NOT NULL,
  `post_category_id` varchar(255) NOT NULL,
  `post_title` varchar(255) NOT NULL,
  `post_author` varchar(255) NOT NULL,
  `post_date` date NOT NULL,
  `post_image` text NOT NULL,
  `post_content` text NOT NULL,
  `post_tags` varchar(255) NOT NULL,
  `post_comment_count` int(11) NOT NULL,
  `post_status` varchar(255) NOT NULL DEFAULT 'draft',
  `post_views_count` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`post_id`, `post_category_id`, `post_title`, `post_author`, `post_date`, `post_image`, `post_content`, `post_tags`, `post_comment_count`, `post_status`, `post_views_count`) VALUES
(85, 'MD Rakib', 'PSD To HTML Design', 'MD', '2021-01-26', 'wallpapersden.com_hrithik-roshan-latest-pics_wxl.jpg', '<h2>ger condimentum volutpat nostra ante nulla libero mollis tristique lectus ut mus, ullamcorper mauris</h2><h4>pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecen.</h4><h4>as risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0),
(86, 'MD Rakib', 'FL Studio 20.7.0.1714 Crack with Keygen Torrent Free Download', 'MD Rakibul', '2021-01-26', 'f8taF2.jpg', '<h2>ger condimentum volutpat nostra ante nulla lib</h2><h4>ero mollis tristique lectus ut mus, ullamcorper mauris pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecenas risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0),
(87, 'MD Rakib', 'FL Studio 20.7.0.1714 Crack with Keygen Torrent Free Download', 'MD Rakibul', '2021-01-26', '27-270334_glowing-wallpapers-hd.jpg', '<h2>ger condimentum volutpat nostra ante nulla lib</h2><h4>ero mollis tristique lectus ut mus, ullamcorper mauris pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecenas risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0),
(88, 'MD Rakib', 'PSD To HTML Design', 'MD', '2021-01-26', 'Hrithik_roshan.jpeg', '<h2>ger condimentum volutpat nostra ante nulla libero mollis tristique lectus ut mus, ullamcorper mauris</h2><h4>pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecen.</h4><h4>as risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0),
(89, 'MD Rakib', 'PSD To HTML Design', 'MD', '2021-01-26', '0aa3631ea86788ee22b518654f2de591.jpg', '<h2>ger condimentum volutpat nostra ante nulla libero mollis tristique lectus ut mus, ullamcorper mauris</h2><h4>pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecen.</h4><h4>as risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0),
(90, 'MD Rakib', 'FL Studio 20.7.0.1714 Crack with Keygen Torrent Free Download', 'MD Rakibul', '2021-01-26', '76-760279_windows-10-4k-wallpaper-windows-10-green-wallpaper.jpg', '<h2>ger condimentum volutpat nostra ante nulla lib</h2><h4>ero mollis tristique lectus ut mus, ullamcorper mauris pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecenas risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0),
(91, 'MD Rakib', 'FL Studio 20.7.0.1714 Crack with Keygen Torrent Free Download', 'MD Rakibul', '2021-01-26', '288051-Cinema_4D-3D-geometry-Circles-abstract-digital_art-computer-concept_art.jpg', '<h2>ger condimentum volutpat nostra ante nulla lib</h2><h4>ero mollis tristique lectus ut mus, ullamcorper mauris pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecenas risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0),
(92, 'MD Rakib', 'PSD To HTML Design', 'MD', '2021-01-26', '29064619_2068608753407548_5520183451033118202_o.jpg', '<h2>ger condimentum volutpat nostra ante nulla libero mollis tristique lectus ut mus, ullamcorper mauris</h2><h4>pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecen.</h4><h4>as risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0),
(93, 'MD Rakib', 'PSD To HTML Design', 'MD', '2021-01-26', 'images.jpg', '<h2>ger condimentum volutpat nostra ante nulla libero mollis tristique lectus ut mus, ullamcorper mauris</h2><h4>pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecen.</h4><h4>as risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0),
(94, 'MD Rakib', 'FL Studio 20.7.0.1714 Crack with Keygen Torrent Free Download', 'MD Rakibul', '2021-01-26', 'cute-girl-smiling-portrait-av.jpg', '<h2>ger condimentum volutpat nostra ante nulla lib</h2><h4>ero mollis tristique lectus ut mus, ullamcorper mauris pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecenas risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0),
(95, 'MD Rakib', 'FL Studio 20.7.0.1714 Crack with Keygen Torrent Free Download', 'MD Rakibul', '2021-01-26', '56337076_123515438800722_8742040910327447552_o - Copy.jpg', '<h2>ger condimentum volutpat nostra ante nulla lib</h2><h4>ero mollis tristique lectus ut mus, ullamcorper mauris pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecenas risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0),
(96, 'MD Rakib', 'PSD To HTML Design', 'MD', '2021-01-26', '71394036_747410799036050_3037504504997085184_o.jpg', '<h2>ger condimentum volutpat nostra ante nulla libero mollis tristique lectus ut mus, ullamcorper mauris</h2><h4>pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecen.</h4><h4>as risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0),
(97, 'MD Rakib', 'PSD To HTML Design', 'MD', '2021-01-26', '1971-war.jpg', '<h2>ger condimentum volutpat nostra ante nulla libero mollis tristique lectus ut mus, ullamcorper mauris</h2><h4>pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecen.</h4><h4>as risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0),
(98, 'MD Rakib', 'FL Studio 20.7.0.1714 Crack with Keygen Torrent Free Download', 'MD Rakibul', '2021-01-26', '78886196_428009191488024_4067181158541033472_n (1).jpg', '<h2>ger condimentum volutpat nostra ante nulla lib</h2><h4>ero mollis tristique lectus ut mus, ullamcorper mauris pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecenas risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0),
(99, 'MD Rakib', 'FL Studio 20.7.0.1714 Crack with Keygen Torrent Free Download', 'MD Rakibul', '2021-01-26', '54256092_2313899912220967_7753387074270527488_o.jpg', '<h2>ger condimentum volutpat nostra ante nulla lib</h2><h4>ero mollis tristique lectus ut mus, ullamcorper mauris pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecenas risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0),
(100, 'MD Rakib', 'PSD To HTML Design', 'MD', '2021-01-26', '629051b3f4a59b5eb55a8bc5d93488e0.jpg', '<h2>ger condimentum volutpat nostra ante nulla libero mollis tristique lectus ut mus, ullamcorper mauris</h2><h4>pulvinar sodales augue montes neque donec leo arcu tempor per. Tempor ridiculus conubia malesuada magna molestie fermentum porta sollicitudin, ante neque parturient sociosqu ligula ullamcorper elementum blandit rhoncus, egestas euismod litora integer vivamus cubilia enim. Purus egestas velit primis aenean maecen.</h4><h4>as risus aliquet, fringilla porta malesuada aptent vulputate donec mus blandit, euismod suscipit luctus consequat justo faucibus. Natoque justo primis dui ad duis egestas convallis pretium scelerisque, morbi eros lacinia ultricies eget est mollis ligula. Iaculis aenean ullamcorper curae felis duis montes sollicitudin porttitor orci lacinia, donec blandit ad augue etiam ultricies feugiat erat gravida.</h4>', 'java,php,you', 0, 'published', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(3) NOT NULL,
  `username` varchar(255) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_firstname` varchar(255) NOT NULL,
  `user_lastname` varchar(255) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `user_image` text NOT NULL,
  `user_role` varchar(255) NOT NULL,
  `randSalt` varchar(255) NOT NULL DEFAULT '$2y$10$rakibisagoodboyyouknow',
  `user_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `user_password`, `user_firstname`, `user_lastname`, `user_email`, `user_image`, `user_role`, `randSalt`, `user_date`) VALUES
(25, 'Rakib', '$1$JCB4L3zr$W0iuvNAehrNcK35wL4L3o/', 'MD', 'Rakib', 'mdrakib@gmail.com', '', 'admin', '$2y$10$rakibisagoodboyyouknow', '2021-01-23'),
(26, 'demo', '$2y$10$rakibisagoodboyyouknouI2EMNBkSZ4WB2GnitAh2zupqz9bWAsK', 'demo', 'demo', 'demo@gmail.com', '', 'admin', '$2y$10$rakibisagoodboyyouknow', '2021-01-23'),
(27, 'mamunhassan', '$2y$10$rakibisagoodboyyouknou2bV.gIdNiI4w7UmJaiciLaCys9YWoR2', 'Mamun', 'Hassan', 'mamunhassan@gmail.com', '', 'subscriber', '$2y$10$rakibisagoodboyyouknow', '2021-01-24');

-- --------------------------------------------------------

--
-- Table structure for table `users_online`
--

CREATE TABLE `users_online` (
  `id` int(11) NOT NULL,
  `session` varchar(255) NOT NULL,
  `time` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users_online`
--

INSERT INTO `users_online` (`id`, `session`, `time`) VALUES
(37, 'hd2k3h1p10ct9ekmthv61av8gf', 1611692025),
(38, 'vlhjqa83slbbq9tc573vdkc80l', 1611691793),
(39, '8hmsh27jio7e6m5eqgq4sccuh1', 1611691795);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `users_online`
--
ALTER TABLE `users_online`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `cat_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users_online`
--
ALTER TABLE `users_online`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
