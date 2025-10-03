-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 04, 2025 at 01:26 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `success_pulse`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_us`
--

CREATE TABLE `about_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `about_us` text DEFAULT NULL,
  `mission_vision` text DEFAULT NULL,
  `mission_one` text DEFAULT NULL,
  `mission_two` text DEFAULT NULL,
  `mission_three` text DEFAULT NULL,
  `video_link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `basic_settings`
--

CREATE TABLE `basic_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nav_logo` varchar(255) DEFAULT NULL,
  `nav_logo_alt` varchar(255) DEFAULT NULL,
  `footer_logo` varchar(255) DEFAULT NULL,
  `footer_logo_alt` varchar(255) DEFAULT NULL,
  `contact` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `basic_settings`
--

INSERT INTO `basic_settings` (`id`, `nav_logo`, `nav_logo_alt`, `footer_logo`, `footer_logo_alt`, `contact`, `email`, `location`, `created_at`, `updated_at`) VALUES
(1, 'http://127.0.0.1:8000/storage/logos/67da6fcb426c9_1742368715.jpeg', NULL, 'http://127.0.0.1:8000/storage/logos/67da6fcb4783a_1742368715.jpeg', NULL, NULL, NULL, NULL, '2025-03-19 02:18:35', '2025-03-19 02:18:35');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `category_id` varchar(255) DEFAULT NULL,
  `subcategory_id` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `region` varchar(255) DEFAULT NULL,
  `video_link` varchar(255) DEFAULT NULL,
  `views` int(11) NOT NULL DEFAULT 0,
  `likes` int(11) NOT NULL DEFAULT 0,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `short_content` text DEFAULT NULL,
  `content_one` text DEFAULT NULL,
  `content_two` text DEFAULT NULL,
  `content_image_one` text DEFAULT NULL,
  `content_image_two` text DEFAULT NULL,
  `content_image_one_alt` text DEFAULT NULL,
  `content_image_two_alt` text DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `user_id`, `image`, `image_alt`, `category_id`, `subcategory_id`, `title`, `slug`, `type`, `region`, `video_link`, `views`, `likes`, `status`, `published_at`, `short_content`, `content_one`, `content_two`, `content_image_one`, `content_image_two`, `content_image_one_alt`, `content_image_two_alt`, `meta_title`, `meta_description`, `meta_keywords`, `created_at`, `updated_at`) VALUES
(1, '1', 'http://127.0.0.1:8000/storage/images/67ffd15d9f864_1744818525.png', 'image alt', '4', '3', 'q', 'q', 'Latest', 'All', NULL, 1, 0, 'published', '2025-03-18 00:42:11', 'We woke reasonably late following the feast and free flowing wine night before. After gathering ourselves and our packs, we headed down to our homestay family’s small dining room for breakfast.', '<p>t</p>', '<p>t</p>', 'http://127.0.0.1:8000/storage/images/67d907b39bacb_1742276531.png', 'http://127.0.0.1:8000/storage/images/67d907b39bf4f_1742276531.png', NULL, NULL, 't', 't', 't', '2025-03-18 00:42:11', '2025-04-16 10:48:45'),
(3, '1', 'http://127.0.0.1:8000/storage/images/67ee9ee7b1631_1743691495.jpg', 'rrr', '9', '10', 'r', 'r', 'Popular', 'North America', NULL, 1, 0, 'published', '2025-04-03 09:44:55', 'We woke reasonably late following the feast and free flowing wine night before. After gathering ourselves and our packs, we headed down to our homestay family’s small dining room for breakfast.', '<p>d</p>', '<p>d</p>', 'http://127.0.0.1:8000/storage/images/67ee9ee7b570b_1743691495.jpg', 'http://127.0.0.1:8000/storage/images/67ee9ee7b5cc4_1743691495.jpg', 'd', 'd', 'd', 'd', 'd', '2025-04-03 09:44:55', '2025-04-07 02:35:08'),
(4, '1', 'http://127.0.0.1:8000/storage/images/67efcb9ff0851_1743768479.jpg', 'tg', '4', '3', 'g', 'g', 'Latest', 'North America', NULL, 1, 0, 'published', '2025-04-04 07:07:59', 'fdsfdsfdsf', '<p>g</p>', '<p>g</p>', 'http://127.0.0.1:8000/storage/images/67efcb9ff35a2_1743768479.png', 'http://127.0.0.1:8000/storage/images/67efcb9ff3aa3_1743768479.jpg', NULL, NULL, 'g', 'g', 'g', '2025-04-04 07:07:59', '2025-04-07 09:58:14'),
(25, '1', 'http://127.0.0.1:8000/storage/images/67efd19f75bc2_1743770015.jpg', 'Ex dolore harum ipsa', '9', '10', 'Sit laboriosam eiu', 'sssss', 'Popular', 'All', NULL, 0, 0, 'draft', '2025-04-04 07:33:35', 'Eaque qui cupiditate', '<p>w</p>', '<p>w</p>', 'http://127.0.0.1:8000/storage/images/67efd19f78248_1743770015.jpg', 'http://127.0.0.1:8000/storage/images/67efd19f7865c_1743770015.jpg', 'Cupidatat quos ea vo', 'Voluptatem consequu', 'Nisi est cupidatat d', 'Elit qui sit labor', 'Sint magna officia o', '2025-04-04 07:33:35', '2025-04-04 07:33:35'),
(27, '1', 'http://127.0.0.1:8000/storage/images/67efd386e67e5_1743770502.jpg', 'Voluptates ullamco e', '4,,', ',,', 'Expedita illum moll', 'qqqqq', 'Popular', 'All', NULL, 1, 0, 'draft', '2025-04-04 07:41:42', 'Sint sed tenetur vo', '<p>q</p>', '<p>q</p>', 'http://127.0.0.1:8000/storage/images/67efd386e9433_1743770502.png', 'http://127.0.0.1:8000/storage/images/67efd386e9905_1743770502.png', 'Neque aliquid odio d', 'Blanditiis voluptate', 'Sunt reiciendis vel', 'Sed eligendi a alias', 'Laborum Enim sequi', '2025-04-04 07:41:42', '2025-04-07 07:47:50'),
(29, '1', 'http://127.0.0.1:8000/storage/images/67f6677b83d82_1744201595.jpg', 'image alt', '4', '3', 'tetttert', 'ertertertertertr', 'Popular', 'All', NULL, 1, 0, 'published', '2025-04-09 07:26:35', 'terterterterter', '<p>erterttertertertert</p>\r\n<p><img src=\"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAD0AAAA+CAYAAACY9hNHAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAPiSURBVHgB7ZtLcttGEIb/7hFTlTgLZptFDO6ysQWdQNDOkrOgTxDpBHJOIOsEkU4Q+QTmxkp2pk4QqHIAwMkBwlTFiV+Ydg8osvgQRIIiKRLjbyGAAKHCz+6Z6ZnpJiyBJIzqeF8LYEzIZOoWUu/dY1DHik0h0sHG27gRtztYMIQFkHz/KOAvTJNItgUU6aV6icc7BGmL0IXlrNWIf0sxZ+Ym2llzw351KESRABHmR0xWTjNj2/P6AW4tOgnVqtYc6n/aRzmLlkZf9iyj7Pi24mcW3bOsJXqGJUOCk4yz01nFzyQ6ebDbZOZfsGDLTiBVtz/+7o/zM5SklGhnXWPvHQnhKVaErtXfHJfp9acWnbddMS/0NMTqkVrKdqZ196lEXwl+pacBVpephU8UnYR7IQs5wXfZfqelY0lU+Hl805f4pptdC5Nz6XUQ7Ki793XvfdOXCi29Ji5dhLr6m62izq3Q0kaMG5ICrCeBkXsvim5eK/qvh3tHcw4ll457/+Th7rVD65h7X7l1goqgHdvWaMc2ZumrsbgyGKGfR68NiU4e7O1jNYOPmcndPNxtDl4bEs1MR6ggLDxk7b7oKysHqCZBEv4Q9T70RRumH1FhjEjfi/Peu2o9dhE1luDb389fdy1tTRMe8C7DgTvmoplQadfuYYi23ZGSsKlB+oe/4Qkak3/DyD5G8IovI11rt5UKRiZiSTcciDfhEdqu7zMPbLH4gIalIeu+UgC/qOtoRQH8ImB4yGfRvsACSeEXqevIFr7zv0qIE23FXsIjROQfbdOUwi9iDcg4hk+wqGiz0YZX/N/mRtzq6JpRG36Qp2zl43QmcgEP0E77uTt2gxO2Z/ABllZ+cH/c7n3VXVzH534eWj8MzYiOUWGY5HnvfGjX8vXmY7f2HaB6pPcvXzZ6H4YmHJboJ1QQIhny4rH96T83H79a9w35QVRLHFy+3Bq8Nja1zEgqZW2h7MnotTHRbtfeEiohXJvrtcmzhdlF6+7mbohSt9657l7hyklGNecWKdaTVN36oOhmoWgXk7u0Q6yf8InpkjeukbkHLYmz+Lqsrrg0ySeT8kO9TIidajW0a/GVdvW4TOrz1EvAXeG1LSt0ihVC3flU95x3ypQ2zFbOEO7ts+TpVwHuDm2/9qAR/9oq+dxtClceBbAbT3X2coglY/MZ4b8nsxauzaVECdY8W0LeSseKTg/ZntxZidIo3cRyjkjokOaYaukiKyG6uI1lR1lM2aEb4mCaIrRNkAglyw4F1Nbp4IVFraVBUoo5sxDRo+QFpvjaWb+uC+2BtQMFpkwdC3EW1PX3/9JlFJh+AphPl9rwajuYAAAAAElFTkSuQmCC\"></p>\r\n<p>rgrgrgrrgerggergergergerg</p>', '<p>ertertterterter</p>', 'http://127.0.0.1:8000/storage/images/67f6677b8688c_1744201595.png', 'http://127.0.0.1:8000/storage/images/67f6677b87546_1744201595.png', 'terter', 'teter', 'ertertrtert', 'erterterterte', 'rterttert', '2025-04-09 07:26:35', '2025-05-28 03:33:32'),
(30, '1', 'http://127.0.0.1:8000/storage/images/67f6696210bbb_1744202082.png', 'Consectetur eveniet', '9,', '10,', 'Labore asperiores ne', 'trfrtgtr', 'Popular', 'North America', NULL, 0, 0, 'draft', '2025-04-09 07:34:42', 'Molestiae vel saepe', '<p>tttttttt</p>\r\n<p><img src=\"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAD0AAAA+CAYAAACY9hNHAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAPiSURBVHgB7ZtLcttGEIb/7hFTlTgLZptFDO6ysQWdQNDOkrOgTxDpBHJOIOsEkU4Q+QTmxkp2pk4QqHIAwMkBwlTFiV+Ydg8osvgQRIIiKRLjbyGAAKHCz+6Z6ZnpJiyBJIzqeF8LYEzIZOoWUu/dY1DHik0h0sHG27gRtztYMIQFkHz/KOAvTJNItgUU6aV6icc7BGmL0IXlrNWIf0sxZ+Ym2llzw351KESRABHmR0xWTjNj2/P6AW4tOgnVqtYc6n/aRzmLlkZf9iyj7Pi24mcW3bOsJXqGJUOCk4yz01nFzyQ6ebDbZOZfsGDLTiBVtz/+7o/zM5SklGhnXWPvHQnhKVaErtXfHJfp9acWnbddMS/0NMTqkVrKdqZ196lEXwl+pacBVpephU8UnYR7IQs5wXfZfqelY0lU+Hl805f4pptdC5Nz6XUQ7Ki793XvfdOXCi29Ji5dhLr6m62izq3Q0kaMG5ICrCeBkXsvim5eK/qvh3tHcw4ll457/+Th7rVD65h7X7l1goqgHdvWaMc2ZumrsbgyGKGfR68NiU4e7O1jNYOPmcndPNxtDl4bEs1MR6ggLDxk7b7oKysHqCZBEv4Q9T70RRumH1FhjEjfi/Peu2o9dhE1luDb389fdy1tTRMe8C7DgTvmoplQadfuYYi23ZGSsKlB+oe/4Qkak3/DyD5G8IovI11rt5UKRiZiSTcciDfhEdqu7zMPbLH4gIalIeu+UgC/qOtoRQH8ImB4yGfRvsACSeEXqevIFr7zv0qIE23FXsIjROQfbdOUwi9iDcg4hk+wqGiz0YZX/N/mRtzq6JpRG36Qp2zl43QmcgEP0E77uTt2gxO2Z/ABllZ+cH/c7n3VXVzH534eWj8MzYiOUWGY5HnvfGjX8vXmY7f2HaB6pPcvXzZ6H4YmHJboJ1QQIhny4rH96T83H79a9w35QVRLHFy+3Bq8Nja1zEgqZW2h7MnotTHRbtfeEiohXJvrtcmzhdlF6+7mbohSt9657l7hyklGNecWKdaTVN36oOhmoWgXk7u0Q6yf8InpkjeukbkHLYmz+Lqsrrg0ySeT8kO9TIidajW0a/GVdvW4TOrz1EvAXeG1LSt0ihVC3flU95x3ypQ2zFbOEO7ts+TpVwHuDm2/9qAR/9oq+dxtClceBbAbT3X2coglY/MZ4b8nsxauzaVECdY8W0LeSseKTg/ZntxZidIo3cRyjkjokOaYaukiKyG6uI1lR1lM2aEb4mCaIrRNkAglyw4F1Nbp4IVFraVBUoo5sxDRo+QFpvjaWb+uC+2BtQMFpkwdC3EW1PX3/9JlFJh+AphPl9rwajuYAAAAAElFTkSuQmCC\"></p>', '<p>tttt</p>', 'http://127.0.0.1:8000/storage/images/67f66962138d6_1744202082.png', 'http://127.0.0.1:8000/storage/images/67f6696213b63_1744202082.png', 'Ea qui temporibus et', 'Itaque in voluptas e', 'Laboriosam deserunt', 'Illo sit sunt conseq', 'Aspernatur consequat', '2025-04-09 07:34:42', '2025-04-09 08:03:28'),
(31, '1', 'http://127.0.0.1:8000/storage/images/67f6708bb628b_1744203915.jpg', 'Et nesciunt ut aut', '9,9', '3,10', 'A fugiat quis sed sa', 'ytgh', 'Latest', 'North America', NULL, 1, 0, 'published', '2025-04-09 08:05:15', 'Iste excepturi maxim', '<p>Local images are uploaded to TinyMCE using the&nbsp;<code>editor.uploadImages()</code>&nbsp;function. This functionality makes it possible for users to save their content&nbsp;<em>before</em>&nbsp;all images have completed uploading. If this occurs and no server path to the remote image is available, the images are saved as&nbsp;<code>Base64</code>.</p>\r\n<p><img src=\"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAD0AAAA+CAYAAACY9hNHAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAPiSURBVHgB7ZtLcttGEIb/7hFTlTgLZptFDO6ysQWdQNDOkrOgTxDpBHJOIOsEkU4Q+QTmxkp2pk4QqHIAwMkBwlTFiV+Ydg8osvgQRIIiKRLjbyGAAKHCz+6Z6ZnpJiyBJIzqeF8LYEzIZOoWUu/dY1DHik0h0sHG27gRtztYMIQFkHz/KOAvTJNItgUU6aV6icc7BGmL0IXlrNWIf0sxZ+Ym2llzw351KESRABHmR0xWTjNj2/P6AW4tOgnVqtYc6n/aRzmLlkZf9iyj7Pi24mcW3bOsJXqGJUOCk4yz01nFzyQ6ebDbZOZfsGDLTiBVtz/+7o/zM5SklGhnXWPvHQnhKVaErtXfHJfp9acWnbddMS/0NMTqkVrKdqZ196lEXwl+pacBVpephU8UnYR7IQs5wXfZfqelY0lU+Hl805f4pptdC5Nz6XUQ7Ki793XvfdOXCi29Ji5dhLr6m62izq3Q0kaMG5ICrCeBkXsvim5eK/qvh3tHcw4ll457/+Th7rVD65h7X7l1goqgHdvWaMc2ZumrsbgyGKGfR68NiU4e7O1jNYOPmcndPNxtDl4bEs1MR6ggLDxk7b7oKysHqCZBEv4Q9T70RRumH1FhjEjfi/Peu2o9dhE1luDb389fdy1tTRMe8C7DgTvmoplQadfuYYi23ZGSsKlB+oe/4Qkak3/DyD5G8IovI11rt5UKRiZiSTcciDfhEdqu7zMPbLH4gIalIeu+UgC/qOtoRQH8ImB4yGfRvsACSeEXqevIFr7zv0qIE23FXsIjROQfbdOUwi9iDcg4hk+wqGiz0YZX/N/mRtzq6JpRG36Qp2zl43QmcgEP0E77uTt2gxO2Z/ABllZ+cH/c7n3VXVzH534eWj8MzYiOUWGY5HnvfGjX8vXmY7f2HaB6pPcvXzZ6H4YmHJboJ1QQIhny4rH96T83H79a9w35QVRLHFy+3Bq8Nja1zEgqZW2h7MnotTHRbtfeEiohXJvrtcmzhdlF6+7mbohSt9657l7hyklGNecWKdaTVN36oOhmoWgXk7u0Q6yf8InpkjeukbkHLYmz+Lqsrrg0ySeT8kO9TIidajW0a/GVdvW4TOrz1EvAXeG1LSt0ihVC3flU95x3ypQ2zFbOEO7ts+TpVwHuDm2/9qAR/9oq+dxtClceBbAbT3X2coglY/MZ4b8nsxauzaVECdY8W0LeSseKTg/ZntxZidIo3cRyjkjokOaYaukiKyG6uI1lR1lM2aEb4mCaIrRNkAglyw4F1Nbp4IVFraVBUoo5sxDRo+QFpvjaWb+uC+2BtQMFpkwdC3EW1PX3/9JlFJh+AphPl9rwajuYAAAAAElFTkSuQmCC\" width=\"293\" height=\"298\"></p>\r\n<div class=\"paragraph\">\r\n<p>TinyMCE uploads edited images with the image uploader. This complements TinyMCE&rsquo;s image editing functionality.</p>\r\n</div>\r\n<div class=\"paragraph\">\r\n<p>Local images that are added through other means are also uploaded using this function, such as images added by drag and drop when using the&nbsp;<a class=\"xref page\" href=\"https://www.tiny.cloud/docs/tinymce/latest/copy-and-paste/#paste_data_images\"><code>paste_data_images</code></a>&nbsp;configuration property, or using the Tiny&nbsp;<a class=\"xref page\" href=\"https://www.tiny.cloud/docs/tinymce/latest/introduction-to-powerpaste/\"><strong>PowerPaste</strong>&nbsp;plugin</a>.</p>\r\n</div>\r\n<div class=\"paragraph\">\r\n<p>TinyMCE automatically updates the&nbsp;<code>&lt;img&gt;</code>&nbsp;src attribute with the new path to the remote image.</p>\r\n</div>\r\n<div class=\"paragraph\">\r\n<p>Local images are uploaded to TinyMCE using the&nbsp;<code>editor.uploadImages()</code>&nbsp;function. This functionality makes it possible for users to save their content&nbsp;<em>before</em>&nbsp;all images have completed uploading. If this occurs and no server path to the remote image is available, the images are saved as&nbsp;<code>Base64</code>.</p>\r\n<p>&nbsp;<img src=\"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAD0AAAA+CAYAAACY9hNHAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAPiSURBVHgB7ZtLcttGEIb/7hFTlTgLZptFDO6ysQWdQNDOkrOgTxDpBHJOIOsEkU4Q+QTmxkp2pk4QqHIAwMkBwlTFiV+Ydg8osvgQRIIiKRLjbyGAAKHCz+6Z6ZnpJiyBJIzqeF8LYEzIZOoWUu/dY1DHik0h0sHG27gRtztYMIQFkHz/KOAvTJNItgUU6aV6icc7BGmL0IXlrNWIf0sxZ+Ym2llzw351KESRABHmR0xWTjNj2/P6AW4tOgnVqtYc6n/aRzmLlkZf9iyj7Pi24mcW3bOsJXqGJUOCk4yz01nFzyQ6ebDbZOZfsGDLTiBVtz/+7o/zM5SklGhnXWPvHQnhKVaErtXfHJfp9acWnbddMS/0NMTqkVrKdqZ196lEXwl+pacBVpephU8UnYR7IQs5wXfZfqelY0lU+Hl805f4pptdC5Nz6XUQ7Ki793XvfdOXCi29Ji5dhLr6m62izq3Q0kaMG5ICrCeBkXsvim5eK/qvh3tHcw4ll457/+Th7rVD65h7X7l1goqgHdvWaMc2ZumrsbgyGKGfR68NiU4e7O1jNYOPmcndPNxtDl4bEs1MR6ggLDxk7b7oKysHqCZBEv4Q9T70RRumH1FhjEjfi/Peu2o9dhE1luDb389fdy1tTRMe8C7DgTvmoplQadfuYYi23ZGSsKlB+oe/4Qkak3/DyD5G8IovI11rt5UKRiZiSTcciDfhEdqu7zMPbLH4gIalIeu+UgC/qOtoRQH8ImB4yGfRvsACSeEXqevIFr7zv0qIE23FXsIjROQfbdOUwi9iDcg4hk+wqGiz0YZX/N/mRtzq6JpRG36Qp2zl43QmcgEP0E77uTt2gxO2Z/ABllZ+cH/c7n3VXVzH534eWj8MzYiOUWGY5HnvfGjX8vXmY7f2HaB6pPcvXzZ6H4YmHJboJ1QQIhny4rH96T83H79a9w35QVRLHFy+3Bq8Nja1zEgqZW2h7MnotTHRbtfeEiohXJvrtcmzhdlF6+7mbohSt9657l7hyklGNecWKdaTVN36oOhmoWgXk7u0Q6yf8InpkjeukbkHLYmz+Lqsrrg0ySeT8kO9TIidajW0a/GVdvW4TOrz1EvAXeG1LSt0ihVC3flU95x3ypQ2zFbOEO7ts+TpVwHuDm2/9qAR/9oq+dxtClceBbAbT3X2coglY/MZ4b8nsxauzaVECdY8W0LeSseKTg/ZntxZidIo3cRyjkjokOaYaukiKyG6uI1lR1lM2aEb4mCaIrRNkAglyw4F1Nbp4IVFraVBUoo5sxDRo+QFpvjaWb+uC+2BtQMFpkwdC3EW1PX3/9JlFJh+AphPl9rwajuYAAAAAElFTkSuQmCC\" width=\"204\" height=\"208\"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <img src=\"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAD0AAAA+CAYAAACY9hNHAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAPiSURBVHgB7ZtLcttGEIb/7hFTlTgLZptFDO6ysQWdQNDOkrOgTxDpBHJOIOsEkU4Q+QTmxkp2pk4QqHIAwMkBwlTFiV+Ydg8osvgQRIIiKRLjbyGAAKHCz+6Z6ZnpJiyBJIzqeF8LYEzIZOoWUu/dY1DHik0h0sHG27gRtztYMIQFkHz/KOAvTJNItgUU6aV6icc7BGmL0IXlrNWIf0sxZ+Ym2llzw351KESRABHmR0xWTjNj2/P6AW4tOgnVqtYc6n/aRzmLlkZf9iyj7Pi24mcW3bOsJXqGJUOCk4yz01nFzyQ6ebDbZOZfsGDLTiBVtz/+7o/zM5SklGhnXWPvHQnhKVaErtXfHJfp9acWnbddMS/0NMTqkVrKdqZ196lEXwl+pacBVpephU8UnYR7IQs5wXfZfqelY0lU+Hl805f4pptdC5Nz6XUQ7Ki793XvfdOXCi29Ji5dhLr6m62izq3Q0kaMG5ICrCeBkXsvim5eK/qvh3tHcw4ll457/+Th7rVD65h7X7l1goqgHdvWaMc2ZumrsbgyGKGfR68NiU4e7O1jNYOPmcndPNxtDl4bEs1MR6ggLDxk7b7oKysHqCZBEv4Q9T70RRumH1FhjEjfi/Peu2o9dhE1luDb389fdy1tTRMe8C7DgTvmoplQadfuYYi23ZGSsKlB+oe/4Qkak3/DyD5G8IovI11rt5UKRiZiSTcciDfhEdqu7zMPbLH4gIalIeu+UgC/qOtoRQH8ImB4yGfRvsACSeEXqevIFr7zv0qIE23FXsIjROQfbdOUwi9iDcg4hk+wqGiz0YZX/N/mRtzq6JpRG36Qp2zl43QmcgEP0E77uTt2gxO2Z/ABllZ+cH/c7n3VXVzH534eWj8MzYiOUWGY5HnvfGjX8vXmY7f2HaB6pPcvXzZ6H4YmHJboJ1QQIhny4rH96T83H79a9w35QVRLHFy+3Bq8Nja1zEgqZW2h7MnotTHRbtfeEiohXJvrtcmzhdlF6+7mbohSt9657l7hyklGNecWKdaTVN36oOhmoWgXk7u0Q6yf8InpkjeukbkHLYmz+Lqsrrg0ySeT8kO9TIidajW0a/GVdvW4TOrz1EvAXeG1LSt0ihVC3flU95x3ypQ2zFbOEO7ts+TpVwHuDm2/9qAR/9oq+dxtClceBbAbT3X2coglY/MZ4b8nsxauzaVECdY8W0LeSseKTg/ZntxZidIo3cRyjkjokOaYaukiKyG6uI1lR1lM2aEb4mCaIrRNkAglyw4F1Nbp4IVFraVBUoo5sxDRo+QFpvjaWb+uC+2BtQMFpkwdC3EW1PX3/9JlFJh+AphPl9rwajuYAAAAAElFTkSuQmCC\" width=\"188\" height=\"191\"></p>\r\n</div>', '<p>hhh</p>', 'http://127.0.0.1:8000/storage/images/67f6708bb85ae_1744203915.png', 'http://127.0.0.1:8000/storage/images/67f6708bb884c_1744203915.png', 'Non consequuntur mol', 'Delectus nulla eius', 'Odit molestiae exped', 'Eos aliquam cumque i', 'Id nihil dignissimos', '2025-04-09 08:05:15', '2025-04-10 07:20:37'),
(32, '1', 'http://127.0.0.1:8000/storage/images/67fce1afb83fe_1744626095.jpg', 'Neque exercitation q', '9', '10', 'Sunt suscipit invent', 'hhhh-iiiiii', 'Popular', 'All', NULL, 0, 0, 'draft', '2025-04-14 05:21:35', 'Aut in tempor magna', '<p>dd</p>', '<p>dsdsd</p>', 'http://127.0.0.1:8000/storage/images/67fce1afd2b05_1744626095.png', 'http://127.0.0.1:8000/storage/images/67fce1afd2e70_1744626095.png', 'Dolore facere dolore', 'Sint placeat quisq', 'Itaque est consequat', 'Labore dolor qui des', 'Hic est quidem et au', '2025-04-14 05:21:35', '2025-04-14 05:21:35'),
(33, '1', 'http://127.0.0.1:8000/storage/images/67fce1dde9b71_1744626141.jpg', 'Qui ullam animi per', '4', '3', 'Culpa cillum volupta', 'eee-pppp', 'Popular', 'All', NULL, 0, 0, 'draft', '2025-04-14 05:22:21', 'Omnis eveniet aliqu', '<p>sdsds</p>', '<p>dsds</p>', 'http://127.0.0.1:8000/storage/images/67fce1ddebd73_1744626141.png', 'http://127.0.0.1:8000/storage/images/67fce1ddec004_1744626141.png', 'Est ipsa eius alias', 'Nulla elit fugiat', 'Error officiis sed d', 'Similique officiis a', 'Quis officia consequ', '2025-04-14 05:22:21', '2025-04-14 05:22:21'),
(35, '3', NULL, NULL, 'Select Category', 'Select Subcategory', 'sdsdsdsadsa', 'sdsdsdsadsa', NULL, 'Europe', NULL, 0, 0, 'draft', '2025-04-14 08:14:59', NULL, 'ccsad', 'ssadsadsdsadsa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-04-14 08:14:59', '2025-04-14 08:15:15');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` varchar(255) DEFAULT NULL,
  `subcategory_id` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `region` varchar(255) DEFAULT NULL,
  `video_link` varchar(255) DEFAULT NULL,
  `views` int(11) NOT NULL DEFAULT 0,
  `likes` int(11) NOT NULL DEFAULT 0,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `payment_type` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `document_name` varchar(255) DEFAULT NULL,
  `document` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `user_id`, `title`, `slug`, `content`, `image`, `category_id`, `subcategory_id`, `type`, `region`, `video_link`, `views`, `likes`, `status`, `published_at`, `payment_type`, `price`, `document_name`, `document`, `meta_title`, `meta_description`, `meta_keywords`, `created_at`, `updated_at`) VALUES
(1, '1', 'Accusamus quia sed a', 'book-one', '<p>ttrtter</p>', 'http://127.0.0.1:8000/storage/images/67fd25fd4bd56_1744643581.jpg', '17,17', '20,20', 'Popular', 'North America', 'https://www.youtube.com/watch?v=Vd7F5VHz5BI&amp;amp;list=RD-2RAq5o5pwc&amp;amp;index=4', 0, 0, 'published', NULL, 'Paid', '432', 'Galena Jensen', 'http://127.0.0.1:8000/storage/documents/67fd25fd5dbc2_1744643581.docx', 'Quaerat culpa porro', 'Non impedit eius do', 'Assumenda laborum am', '2025-04-14 10:13:01', '2025-04-14 10:28:08');

-- --------------------------------------------------------

--
-- Table structure for table `business_ideas`
--

CREATE TABLE `business_ideas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` varchar(255) DEFAULT NULL,
  `subcategory_id` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `region` varchar(255) DEFAULT NULL,
  `video_link` varchar(255) DEFAULT NULL,
  `views` int(11) NOT NULL DEFAULT 0,
  `likes` int(11) NOT NULL DEFAULT 0,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `payment_type` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `document_name` varchar(50) DEFAULT NULL,
  `document` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `business_ideas`
--

INSERT INTO `business_ideas` (`id`, `user_id`, `title`, `slug`, `content`, `image`, `category_id`, `subcategory_id`, `type`, `region`, `video_link`, `views`, `likes`, `status`, `published_at`, `payment_type`, `price`, `document_name`, `document`, `meta_title`, `meta_description`, `meta_keywords`, `created_at`, `updated_at`) VALUES
(2, '1', 'r', 'r', '<p>r</p>', 'http://127.0.0.1:8000/storage/images/67ee9db26b00c_1743691186.jpg', '10', '11', 'Popular', 'All', 'https://www.youtube.com/watch?v=Vd7F5VHz5BI&amp;amp;amp;list=RD-2RAq5o5pwc&amp;amp;amp;index=4', 6, 0, 'published', NULL, 'Paid', '200', 'document name', 'http://127.0.0.1:8000/storage/documents/67ee9db26e07a_1743691186.docx', 'r', 'r', 'r', '2025-04-03 09:39:46', '2025-04-10 10:33:32'),
(3, '3', 'fdfdfdfdfd', 'fdfdfdfdfd', 'vxvvvvdsvcxvcxvcxvcxv', 'http://127.0.0.1:8000/storage/images/67fd044384a44_1744634947.jpg', '10', '11', NULL, 'North America', 'https://www.youtube.com/watch?v=Vd7F5VHz5BI&amp;list=RD-2RAq5o5pwc&amp;index=4', 0, 0, 'draft', '2025-04-14 07:49:07', NULL, NULL, NULL, 'http://127.0.0.1:8000/storage/documents/67fd04438c861_1744634947.jpg', NULL, NULL, NULL, '2025-04-14 07:49:07', '2025-04-14 07:49:07'),
(4, '3', 'dfdfdfdf', 'dfdfdfdf', 'fdsfdsfdsf', 'http://127.0.0.1:8000/storage/images/67fd052f73b97_1744635183.jpg', '10', '11', NULL, 'Select Your Region', 'https://www.youtube.com/watch?v=Vd7F5VHz5BI&amp;list=RD-2RAq5o5pwc&amp;index=4', 0, 0, 'draft', '2025-04-14 07:53:03', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-04-14 07:53:03', '2025-04-14 07:53:03');

-- --------------------------------------------------------

--
-- Table structure for table `business_news`
--

CREATE TABLE `business_news` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` varchar(255) DEFAULT NULL,
  `subcategory_id` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `region` varchar(255) DEFAULT NULL,
  `video_link` varchar(255) DEFAULT NULL,
  `views` int(11) NOT NULL DEFAULT 0,
  `likes` int(11) NOT NULL DEFAULT 0,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `payment_type` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `document_name` varchar(50) DEFAULT NULL,
  `document` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `business_news`
--

INSERT INTO `business_news` (`id`, `user_id`, `title`, `slug`, `content`, `image`, `category_id`, `subcategory_id`, `type`, `region`, `video_link`, `views`, `likes`, `status`, `published_at`, `payment_type`, `price`, `document_name`, `document`, `meta_title`, `meta_description`, `meta_keywords`, `created_at`, `updated_at`) VALUES
(1, '3', 't', 'test-business-ideas-slug', '<div class=\"sc-18fde0d6-0 dlWCEZ\" data-component=\"text-block\">\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">Speaking at a news conference in Moscow on Thursday, Putin said of the ceasefire proposal: \"The idea is right - and we support it - but there are questions that we need to discuss.\"</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">A ceasefire should lead to \"an enduring peace and remove the root causes of this crisis\", Putin said.</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">\"We need to negotiate with our American colleagues and partners,\" he said. \"Maybe I\'ll have a call with Donald Trump.\"</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">Putin added: \"It will be good for the Ukrainian side to achieve a 30-day ceasefire.</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">\"We are in favour of it, but there are nuances.\"</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">One of the areas of contention is Russia\'s Kursk region, Putin said, where Ukraine launched a military incursion last year and captured some territory.</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">He claimed Russia was fully back in control of Kursk, and said Ukrainian troops there \"have been isolated\".</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">\"They are trying to leave, but we are in control. Their equipment has been abandoned.\"</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">\"There are two options for Ukrainians in Kursk - surrender or die.\"</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">Outlining some of his questions over how a ceasefire would work, Putin asked: \"How will those 30 days be used? For Ukraine to mobilise? Rearm? Train people? Or none of that? Then a question &ndash; how will that be controlled?\"</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">\"Who will give the order to end the fighting? At what cost? Who decides who has broken any possible ceasefire, over 2,000km? All those questions need meticulous work from both sides. Who polices it?\"</p>\r\n</div>\r\n<div class=\"sc-18fde0d6-0 dlWCEZ\" data-component=\"text-block\">\r\n<ul class=\"sc-5c9c90b0-0 ggNdZQ\">\r\n<li class=\"sc-8d73edac-0 ezcCTE\"><a class=\"sc-c9299ecf-0 kNHAVz\" href=\"https://www.bbc.co.uk/news/articles/cg70y3ydmdno\" target=\"_self\">Is Putin ready for a ceasefire or playing for time?</a></li>\r\n</ul>\r\n</div>', 'http://127.0.0.1:8000/storage/images/67d28042113cd_1741848642.png', '5,11,12', '4,12,13', 'Popular', 'Europe', 'https://www.youtube.com/watch?v=Vd7F5VHz5BI&amp;amp;amp;amp;amp;amp;amp;amp;list=RD-2RAq5o5pwc&amp;amp;amp;amp;amp;amp;amp;amp;index=4', 0, 0, 'published', '2025-03-13 01:50:42', 'Free', '200', 'document name', 'http://127.0.0.1:8000/storage/documents/67d28042138a6_1741848642.docx', 'edfr', 'edfr', 'edfr', '2025-03-13 01:50:42', '2025-04-07 08:35:40');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:82:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:14:\"view_dashboard\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:12:\"manage_users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:10:\"view_users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:10:\"edit_users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:12:\"delete_users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:17:\"manage_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:15:\"view_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:15:\"edit_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:17:\"delete_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:20:\"manage_subcategories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:18:\"view_subcategories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:18:\"edit_subcategories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:20:\"delete_subcategories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:17:\"manage_interviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:15:\"view_interviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:15:\"edit_interviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:17:\"delete_interviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:21:\"manage_business_ideas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:19:\"view_business_ideas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:19:\"edit_business_ideas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:21:\"delete_business_ideas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:20:\"manage_business_news\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:18:\"view_business_news\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:18:\"edit_business_news\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:20:\"delete_business_news\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:22:\"manage_success_stories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:20:\"view_success_stories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:20:\"edit_success_stories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:22:\"delete_success_stories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:10:\"view_blogs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:10:\"edit_blogs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:31;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:12:\"delete_blogs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:32;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:16:\"manage_resources\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:33;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:14:\"view_resources\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:34;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:14:\"edit_resources\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:35;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:16:\"delete_resources\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:36;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:14:\"manage_courses\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:37;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:12:\"view_courses\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:38;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:12:\"edit_courses\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:39;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:14:\"delete_courses\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:40;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:15:\"manage_about_us\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:41;a:4:{s:1:\"a\";i:42;s:1:\"b\";s:13:\"view_about_us\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:42;a:4:{s:1:\"a\";i:43;s:1:\"b\";s:13:\"edit_about_us\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:43;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:15:\"delete_about_us\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:44;a:4:{s:1:\"a\";i:45;s:1:\"b\";s:21:\"manage_privacy_policy\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:45;a:4:{s:1:\"a\";i:46;s:1:\"b\";s:19:\"view_privacy_policy\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:46;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:19:\"edit_privacy_policy\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:47;a:4:{s:1:\"a\";i:48;s:1:\"b\";s:21:\"delete_privacy_policy\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:48;a:4:{s:1:\"a\";i:49;s:1:\"b\";s:20:\"manage_basic_setting\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:49;a:4:{s:1:\"a\";i:50;s:1:\"b\";s:18:\"view_basic_setting\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:50;a:4:{s:1:\"a\";i:51;s:1:\"b\";s:18:\"edit_basic_setting\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:51;a:4:{s:1:\"a\";i:52;s:1:\"b\";s:20:\"delete_basic_setting\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:52;a:4:{s:1:\"a\";i:53;s:1:\"b\";s:8:\"settings\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:53;a:4:{s:1:\"a\";i:54;s:1:\"b\";s:13:\"view_settings\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:54;a:4:{s:1:\"a\";i:55;s:1:\"b\";s:13:\"edit_settings\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:55;a:4:{s:1:\"a\";i:56;s:1:\"b\";s:15:\"delete_settings\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:56;a:4:{s:1:\"a\";i:57;s:1:\"b\";s:16:\"manage_meta_tags\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:57;a:4:{s:1:\"a\";i:58;s:1:\"b\";s:14:\"view_meta_tags\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:58;a:4:{s:1:\"a\";i:59;s:1:\"b\";s:14:\"edit_meta_tags\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:59;a:4:{s:1:\"a\";i:60;s:1:\"b\";s:16:\"delete_meta_tags\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:60;a:4:{s:1:\"a\";i:61;s:1:\"b\";s:27:\"manage_roles_and_permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:61;a:4:{s:1:\"a\";i:62;s:1:\"b\";s:25:\"view_roles_and_permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:62;a:4:{s:1:\"a\";i:63;s:1:\"b\";s:25:\"edit_roles_and_permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:63;a:4:{s:1:\"a\";i:64;s:1:\"b\";s:27:\"delete_roles_and_permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:64;a:4:{s:1:\"a\";i:65;s:1:\"b\";s:17:\"create_interviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:65;a:4:{s:1:\"a\";i:66;s:1:\"b\";s:21:\"create_business_ideas\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:66;a:4:{s:1:\"a\";i:67;s:1:\"b\";s:20:\"create_business_news\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:67;a:4:{s:1:\"a\";i:68;s:1:\"b\";s:17:\"create_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:68;a:4:{s:1:\"a\";i:69;s:1:\"b\";s:14:\"create_courses\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:69;a:4:{s:1:\"a\";i:70;s:1:\"b\";s:16:\"create_resources\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:70;a:4:{s:1:\"a\";i:71;s:1:\"b\";s:20:\"create_subcategories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:71;a:4:{s:1:\"a\";i:72;s:1:\"b\";s:22:\"create_success_stories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:72;a:4:{s:1:\"a\";i:73;s:1:\"b\";s:13:\"login_as_user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:73;a:4:{s:1:\"a\";i:74;s:1:\"b\";s:11:\"manage_book\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:74;a:4:{s:1:\"a\";i:75;s:1:\"b\";s:9:\"view_book\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:75;a:4:{s:1:\"a\";i:76;s:1:\"b\";s:9:\"edit_book\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:76;a:4:{s:1:\"a\";i:77;s:1:\"b\";s:11:\"delete_book\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:77;a:4:{s:1:\"a\";i:78;s:1:\"b\";s:11:\"create_book\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:78;a:4:{s:1:\"a\";i:79;s:1:\"b\";s:11:\"manage_faqs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:79;a:4:{s:1:\"a\";i:80;s:1:\"b\";s:11:\"create_faqs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:80;a:4:{s:1:\"a\";i:81;s:1:\"b\";s:9:\"edit_faqs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:81;a:4:{s:1:\"a\";i:82;s:1:\"b\";s:11:\"delete_faqs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}}s:5:\"roles\";a:2:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:11:\"super_admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:5:\"admin\";s:1:\"c\";s:3:\"web\";}}}', 1749731711);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `type`, `description`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'cat one', 'Courses', NULL, 'cat-one', '2025-03-13 04:06:20', '2025-03-24 05:17:20'),
(2, 'cat two', NULL, NULL, 'cat-two', '2025-03-14 04:15:49', '2025-03-14 04:15:49'),
(3, 'cat three', 'Success Stories', NULL, 'cat-three', '2025-03-14 04:15:57', '2025-03-25 04:39:45'),
(4, 'cat 5', 'Blogs', 'test', NULL, '2025-03-24 04:48:15', '2025-03-24 04:48:15'),
(5, 'cat 6', 'Business News', NULL, 'cat-6', '2025-03-24 04:50:23', '2025-03-24 04:50:23'),
(6, 'cat six', 'Interviews', 'test', 'cat-six', '2025-03-26 00:50:28', '2025-03-26 00:50:28'),
(7, 'interviews cat one', 'Interviews', NULL, 'interviews-cat-one', '2025-03-26 06:05:26', '2025-03-26 06:05:26'),
(8, 'interviews cat two', 'Interviews', '<p>dsdsadsa</p>', 'interviews-cat-two', '2025-03-26 06:05:45', '2025-04-03 08:05:21'),
(9, 'blog2', 'Blogs', NULL, 'blog2', '2025-03-27 06:41:21', '2025-03-27 06:41:21'),
(10, 'business idwas cat 1', 'Business Ideas', NULL, 'business-idwas-cat-1', '2025-03-27 07:40:16', '2025-03-27 07:40:16'),
(11, 'business news cat 1', 'Business News', NULL, 'business-news-cat-1', '2025-03-28 04:34:34', '2025-03-28 04:34:34'),
(12, 'business news cat 2', 'Business News', NULL, 'business-news-cat-2', '2025-03-28 04:34:53', '2025-03-28 04:34:53'),
(13, 'Resource cat', 'Resources', NULL, 'resource-cat', '2025-04-03 06:47:54', '2025-04-03 06:47:54'),
(14, 'cat resou', 'Resources', NULL, 'cat-resou', '2025-04-03 07:39:41', '2025-04-03 07:39:41'),
(15, 'cat 2', 'Courses', '<p>t</p>', 'cat-2', '2025-04-04 04:05:16', '2025-04-04 04:05:16'),
(17, 'book 1', 'Book', NULL, 'book-1', '2025-04-14 10:04:47', '2025-04-14 10:04:47');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `commentable_type` varchar(255) NOT NULL,
  `commentable_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `reply` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tag` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `category_id` varchar(255) DEFAULT NULL,
  `subcategory_id` varchar(255) DEFAULT NULL,
  `region` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `heading` varchar(255) DEFAULT NULL,
  `short_description` varchar(255) DEFAULT NULL,
  `course_price` varchar(255) DEFAULT NULL,
  `course_discount_price` varchar(255) DEFAULT NULL,
  `course_include` varchar(255) DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `study` varchar(255) DEFAULT NULL,
  `requirements` varchar(255) DEFAULT NULL,
  `certificate` varchar(255) DEFAULT NULL,
  `enrolled` varchar(255) DEFAULT NULL,
  `rating` varchar(255) DEFAULT NULL,
  `redirect_url` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `tag`, `image`, `image_alt`, `category_id`, `subcategory_id`, `region`, `type`, `status`, `heading`, `short_description`, `course_price`, `course_discount_price`, `course_include`, `duration`, `study`, `requirements`, `certificate`, `enrolled`, `rating`, `redirect_url`, `slug`, `meta_title`, `meta_description`, `meta_keywords`, `created_at`, `updated_at`) VALUES
(1, 'Free', 'http://127.0.0.1:8000/storage/courses/67daa268e455d_1742381672.jpg', 'image alt', '1,15', '1,15', 'Asia', 'Popular', 'Published', 'testing', 'testing', '500', '250', NULL, '450', 'Online', 'no requirement', 'On complete', '456', '4.5', 'https://getbootstrap.com/docs/4.0/utilities/spacing/', 'qwsd', 'testing', 'testing', 'testing', '2025-03-13 04:07:45', '2025-04-14 03:36:11'),
(2, 'Free', 'http://127.0.0.1:8000/storage/courses/67eea0ab621f8_1743691947.jpg', 't', '15', '16', 'All', 'Popular', 'Published', 'tttttttttt', 't', '333', '333', NULL, '200', 'Online', 'no requirement', 'On complete', '125', '5', 'https://getbootstrap.com/docs/4.0/utilities/spacing/', 'dserff', 'd', 'r', 'r', '2025-04-03 09:52:27', '2025-04-14 03:01:39'),
(3, 'Free', 'http://127.0.0.1:8000/storage/courses/67f7b4decbb50_1744286942.jpg', NULL, '1', '17', 'Europe', 'Latest', 'Published', 'AI Strategy Development', NULL, '500', '250', NULL, '450', 'Online', 'no requirement', 'On complete', '125', '5', 'https://getbootstrap.com/docs/4.0/utilities/spacing/', 'course-three', 'course-three', 'ee', 'ee', '2025-04-10 07:09:02', '2025-04-10 07:09:02'),
(4, 'Free', 'http://127.0.0.1:8000/storage/courses/67f7b57f43588_1744287103.jpg', 'A est est deleniti n', '1', '18', 'North America', 'Popular', 'published', 'Ea aut voluptas debi', 'Reprehenderit aut vo', '146', '331', NULL, 'Molestias dolorum fa', 'Quo non sit aliquam', 'Eligendi assumenda c', 'Eligendi nesciunt i', 'Officiis consectetur', 'Quaerat non debitis', 'Illo officia tempora', 'veniam-illo-accusam', 'Asperiores corporis', 'A quam corporis in q', 'Doloremque fugiat l', '2025-04-10 07:11:43', '2025-04-14 10:31:10');

-- --------------------------------------------------------

--
-- Table structure for table `course_certifications`
--

CREATE TABLE `course_certifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description_one` varchar(255) DEFAULT NULL,
  `description_two` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_certifications`
--

INSERT INTO `course_certifications` (`id`, `course_id`, `image`, `image_alt`, `file`, `title`, `description_one`, `description_two`, `created_at`, `updated_at`) VALUES
(1, 1, 'http://127.0.0.1:8000/storage/images/67d2aea96e3a6_1741860521.png', 'image alt', NULL, 'testing', 'avigate the complexities of abnormal behaviour, gaining insights into psychological disorders and their impact. Navigate in order.', 'Navigate the complexities of abnormal behaviour, gaining insights into psychological disorders and their impact. Navigate in order.', '2025-03-13 05:08:41', '2025-03-13 05:08:41');

-- --------------------------------------------------------

--
-- Table structure for table `course_faqs`
--

CREATE TABLE `course_faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `question` varchar(255) DEFAULT NULL,
  `answer` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_faqs`
--

INSERT INTO `course_faqs` (`id`, `course_id`, `question`, `answer`, `created_at`, `updated_at`) VALUES
(1, 1, 'Is this course free for everyone or just for me?', 'This course is free for everyone. You can enroll and access all materials without any cost.', '2025-03-13 05:07:36', '2025-03-13 05:07:36'),
(2, 1, 'Is this course free for everyone or just for me?', 'This course is free for everyone.', '2025-03-13 05:07:43', '2025-03-13 05:13:55');

-- --------------------------------------------------------

--
-- Table structure for table `course_key_aspects`
--

CREATE TABLE `course_key_aspects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `logo_alt` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_key_aspects`
--

INSERT INTO `course_key_aspects` (`id`, `course_id`, `logo`, `logo_alt`, `title`, `created_at`, `updated_at`) VALUES
(1, 1, 'http://127.0.0.1:8000/storage/logos/67d2ae17c966f_1741860375.png', 'testing', 'testing', '2025-03-13 05:06:15', '2025-03-13 05:06:15'),
(2, 1, 'http://127.0.0.1:8000/storage/logos/67d2ae226f6cf_1741860386.png', 'testing', 'testing', '2025-03-13 05:06:26', '2025-03-13 05:06:26');

-- --------------------------------------------------------

--
-- Table structure for table `course_key_concepts`
--

CREATE TABLE `course_key_concepts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_key_concepts`
--

INSERT INTO `course_key_concepts` (`id`, `course_id`, `title`, `created_at`, `updated_at`) VALUES
(1, '1', 'testing', '2025-03-13 05:06:35', '2025-03-13 05:06:35'),
(2, '1', 'testing', '2025-03-13 05:06:43', '2025-03-13 05:06:43');

-- --------------------------------------------------------

--
-- Table structure for table `course_learner_stories`
--

CREATE TABLE `course_learner_stories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `comment` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_learner_stories`
--

INSERT INTO `course_learner_stories` (`id`, `course_id`, `image`, `image_alt`, `name`, `designation`, `comment`, `created_at`, `updated_at`) VALUES
(1, 1, 'http://127.0.0.1:8000/storage/images/67d2ae858353d_1741860485.png', 'testing', 'testing', 'Developer', '“Thanks for optimization of algorithm, we reduced delivery times by 35% and cut fuel costs by 20%. Our operations are now faster, more efficient, and eco-friendly.”', '2025-03-13 05:08:05', '2025-03-13 05:08:05'),
(2, 1, 'http://127.0.0.1:8000/storage/images/67d2ae937bba8_1741860499.png', 'image alt', 'juniad Rehman', 'Developer', '“Thanks for optimization of algorithm, we reduced delivery times by 35% and cut fuel costs by 20%. Our operations are now faster, more efficient, and eco-friendly.”', '2025-03-13 05:08:19', '2025-03-13 05:08:19');

-- --------------------------------------------------------

--
-- Table structure for table `course_syllabi`
--

CREATE TABLE `course_syllabi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `hours` varchar(255) DEFAULT NULL,
  `module` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description_one` varchar(255) DEFAULT NULL,
  `description_two` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_syllabi`
--

INSERT INTO `course_syllabi` (`id`, `course_id`, `hours`, `module`, `title`, `description_one`, `description_two`, `created_at`, `updated_at`) VALUES
(1, 1, '450', 'Module 1', 'testing', 'avigate the complexities of abnormal behaviour, gaining insights into psychological disorders and their impact. Navigate in order.', 'Navigate the complexities of abnormal behaviour, gaining insights into psychological disorders and their impact. Navigate in order.', '2025-03-13 05:07:11', '2025-03-13 05:07:11'),
(2, 1, '450', 'Module 1', 'testing', 'avigate the complexities of abnormal behaviour, gaining insights into psychological disorders and their impact. Navigate in order.', 'Navigate the complexities of abnormal behaviour, gaining insights into psychological disorders and their impact. Navigate in order.', '2025-03-13 05:07:24', '2025-03-13 05:07:24');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `forum_supports`
--

CREATE TABLE `forum_supports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `issue_title` varchar(255) DEFAULT NULL,
  `issue_detail` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `interviews`
--

CREATE TABLE `interviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` varchar(255) DEFAULT NULL,
  `subcategory_id` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `region` varchar(255) DEFAULT NULL,
  `video_link` varchar(255) DEFAULT NULL,
  `views` int(11) NOT NULL DEFAULT 0,
  `likes` int(11) NOT NULL DEFAULT 0,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `interviews`
--

INSERT INTO `interviews` (`id`, `user_id`, `title`, `slug`, `content`, `image`, `category_id`, `subcategory_id`, `type`, `region`, `video_link`, `views`, `likes`, `status`, `published_at`, `meta_title`, `meta_description`, `meta_keywords`, `created_at`, `updated_at`) VALUES
(1, '3', 'Interview', 'test', '<p class=\"sc-eb7bd5f6-0 fezwLZ\">Russian President Vladimir Putin said he agreed with the idea of a ceasefire in Ukraine, but that \"questions\" remained about the nature of a truce as he set out a number of tough conditions.</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">The Russian president was responding to&nbsp;<a class=\"sc-c9299ecf-0 beIoQm\" href=\"https://www.bbc.co.uk/news/articles/c5y42125239o\" target=\"_self\">a plan for a 30-day ceasefire</a>, which Ukraine agreed to earlier this week after talks with the US.</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">Ukrainian President Volodymyr Zelensky described Putin\'s response to the plan as \"manipulative\" and called for more sanctions on Russia.</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">Meanwhile, the US placed further sanctions on Russian oil, gas and banking sectors.<br><br><br></p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">Speaking at a news conference in Moscow on Thursday, Putin said of the ceasefire proposal: \"The idea is right - and we support it - but there are questions that we need to discuss.\"</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">A ceasefire should lead to \"an enduring peace and remove the root causes of this crisis\", Putin said.</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">\"We need to negotiate with our American colleagues and partners,\" he said. \"Maybe I\'ll have a call with Donald Trump.\"</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">Putin added: \"It will be good for the Ukrainian side to achieve a 30-day ceasefire.</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">\"We are in favour of it, but there are nuances.\"</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">One of the areas of contention is Russia\'s Kursk region, Putin said, where Ukraine launched a military incursion last year and captured some territory.</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">He claimed Russia was fully back in control of Kursk, and said Ukrainian troops there \"have been isolated\".</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">\"They are trying to leave, but we are in control. Their equipment has been abandoned.\"</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">\"There are two options for Ukrainians in Kursk - surrender or die.\"</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">Outlining some of his questions over how a ceasefire would work, Putin asked: \"How will those 30 days be used? For Ukraine to mobilise? Rearm? Train people? Or none of that? Then a question &ndash; how will that be controlled?\"</p>\r\n<p class=\"sc-eb7bd5f6-0 fezwLZ\">\"Who will give the order to end the fighting? At what cost? Who decides who has broken any possible ceasefire, over 2,000km? All those questions need meticulous work from both sides. Who polices it?\"</p>', 'http://127.0.0.1:8000/storage/images/67d2808ad5b4f_1741848714.png', '7', '6', 'Popular', 'North America', 'https://www.youtube.com/watch?v=Vd7F5VHz5BI&amp;amp;amp;list=RD-2RAq5o5pwc&amp;amp;amp;index=4', 2, 0, 'draft', '2025-03-13 01:51:54', 't', 't', 't', '2025-03-13 01:51:54', '2025-04-03 09:02:15'),
(2, '1', 'testing 1', 'testing-1', '<p>testing 1</p>', 'http://127.0.0.1:8000/storage/images/67ffcf6544e36_1744818021.jpg', '7', '7', 'Latest', 'Asia', 'https://www.youtube.com/watch?v=Vd7F5VHz5BI&amp;amp;amp;list=RD-2RAq5o5pwc&amp;amp;amp;index=4', 2, 0, 'published', NULL, 'testing 1', 'testing 1', 'testing 1', '2025-03-19 02:31:22', '2025-04-16 10:40:21'),
(3, '1', 'Best Interview', 'best-interview', '<p>testing 1</p>', 'http://127.0.0.1:8000/storage/images/67ffd132940c5_1744818482.jpg', '', '3', 'Latest', 'Europe', 'https://www.youtube.com/watch?v=Vd7F5VHz5BI&amp;amp;amp;list=RD-2RAq5o5pwc&amp;amp;amp;index=4', 1, 0, 'published', NULL, 'testing 1', 'testing 1', 'testing 1', '2025-03-19 02:31:47', '2025-04-16 10:48:02'),
(7, '1', 'tttttttt', 'tttttttt', '<p>t</p>', 'http://127.0.0.1:8000/storage/images/67e533a186674_1743074209.jpg', '7', '7', 'Latest', 'North America', 'https://www.youtube.com/watch?v=Vd7F5VHz5BI&list=RD-2RAq5o5pwc&index=4', 0, 0, 'published', NULL, 't', 't', 't', '2025-03-27 06:16:49', '2025-03-27 06:16:49'),
(8, '1', 't', 't-1', '<p>t</p>', 'http://127.0.0.1:8000/storage/images/67e533de8f43c_1743074270.png', '7,8', '6,9', 'Latest', 'North America', 'https://www.youtube.com/watch?v=ItDzvrQ53-s', 0, 0, 'published', NULL, 't', 't', 't', '2025-03-27 06:17:50', '2025-03-27 06:17:50'),
(10, '1', 'test', 'test-1', '<p>test</p>', 'http://127.0.0.1:8000/storage/images/67ee9b37948bd_1743690551.jpg', '7', '7', 'Latest', 'North America', 'https://www.youtube.com/watch?v=Vd7F5VHz5BI&amp;list=RD-2RAq5o5pwc&amp;index=4', 0, 0, 'published', NULL, 'test', 'test', 'test', '2025-04-03 09:29:11', '2025-04-03 09:29:11'),
(12, '1', 'test', 'test-slug', '<p>test</p>', 'http://127.0.0.1:8000/storage/images/67ee9c1d6f0ce_1743690781.jpg', '7,8', '6,8', 'Latest', 'All', 'https://www.youtube.com/watch?v=Vd7F5VHz5BI&amp;list=RD-2RAq5o5pwc&amp;index=4', 1, 0, 'published', NULL, 'test title', 'qqqq', 'qqqq', '2025-04-03 09:33:01', '2025-04-07 10:12:27'),
(13, '1', 'Est culpa animi et', 'wwwwwww', '<p>r</p>', 'http://127.0.0.1:8000/storage/images/67efe9e33d2d7_1743776227.jpg', '7', '6', 'Popular', 'All', 'https://www.youtube.com/watch?v=Vd7F5VHz5BI&amp;amp;list=RD-2RAq5o5pwc&amp;amp;index=4', 2, 0, 'draft', NULL, 'Provident vero est', 'Quaerat eiusmod aliq', 'Fuga Nostrum enim e', '2025-04-04 09:17:07', '2025-04-14 10:35:13');

-- --------------------------------------------------------

--
-- Table structure for table `interviews_page_settings`
--

CREATE TABLE `interviews_page_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `heading` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `likeable_type` varchar(255) NOT NULL,
  `likeable_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meta_tags`
--

CREATE TABLE `meta_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page` varchar(255) NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(125, '0001_01_01_000000_create_users_table', 1),
(126, '0001_01_01_000001_create_cache_table', 1),
(127, '0001_01_01_000002_create_jobs_table', 1),
(128, '2025_01_14_122229_create_blogs_table', 1),
(129, '2025_01_15_072841_create_settings_table', 1),
(130, '2025_01_15_113917_create_courses_table', 1),
(131, '2025_01_29_214958_create_requests_table', 1),
(132, '2025_01_30_084358_create_course_key_aspects_table', 1),
(133, '2025_01_30_084543_create_course_faqs_table', 1),
(134, '2025_01_30_084631_create_course_learner_stories_table', 1),
(135, '2025_01_30_084642_create_course_certifications_table', 1),
(136, '2025_01_30_084958_create_course_syllabi_table', 1),
(137, '2025_01_31_084316_create_meta_tags_table', 1),
(138, '2025_02_05_074942_create_basic_settings_table', 1),
(139, '2025_02_05_111413_create_course_key_concepts_table', 1),
(140, '2025_02_06_085808_create_privacy_policies_table', 1),
(141, '2025_02_06_130439_create_forum_supports_table', 1),
(142, '2025_02_12_085900_create_mission_visions_table', 1),
(143, '2025_02_21_130010_create_categories_table', 1),
(144, '2025_02_21_130016_create_sub_categories_table', 1),
(145, '2025_02_24_105257_create_interviews_table', 1),
(146, '2025_02_24_110900_create_success_stories_table', 1),
(147, '2025_02_24_110914_create_business_ideas_table', 1),
(148, '2025_02_27_085902_create_about_us_table', 1),
(149, '2025_02_27_101906_create_contact_us_table', 1),
(150, '2025_02_27_104432_create_news_letter_subscriptions_table', 1),
(151, '2025_03_03_044440_create_comments_table', 1),
(152, '2025_03_03_044441_create_likes_table', 1),
(153, '2025_03_11_051026_create_interviews_page_settings_table', 1),
(154, '2025_03_11_102035_create_business_news_table', 1),
(155, '2025_03_12_072441_create_permission_tables', 1),
(156, '2025_03_13_070910_create_views_table', 2),
(157, '2025_03_14_103841_create_resources_table', 3),
(158, '2025_03_18_051545_create_related_items_table', 4),
(159, '2025_03_18_052006_create_related_items_table', 5),
(160, '2025_03_28_065614_create_module_category_subcategory_pivot_table', 6),
(161, '2025_04_04_112221_create_tags_table', 7),
(163, '2025_04_04_112636_create_taggables_table', 8),
(164, '2025_04_04_112311_create_post_tag_table', 9),
(165, '2025_04_14_140343_create_books_table', 10),
(170, '2025_04_18_095318_create_related_faqs_table', 11),
(171, '2025_04_18_131348_create_otps_table', 12);

-- --------------------------------------------------------

--
-- Table structure for table `mission_visions`
--

CREATE TABLE `mission_visions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mission` varchar(255) DEFAULT NULL,
  `vision` varchar(255) DEFAULT NULL,
  `core_values` varchar(255) DEFAULT NULL,
  `future_recomendations` varchar(255) DEFAULT NULL,
  `integrity` varchar(255) DEFAULT NULL,
  `innovation` varchar(255) DEFAULT NULL,
  `collaboration` varchar(255) DEFAULT NULL,
  `excellence` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 3);

-- --------------------------------------------------------

--
-- Table structure for table `module_category_subcategory_pivot`
--

CREATE TABLE `module_category_subcategory_pivot` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module_type` varchar(255) NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sub_category_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `module_category_subcategory_pivot`
--

INSERT INTO `module_category_subcategory_pivot` (`id`, `module_type`, `module_id`, `category_id`, `sub_category_id`, `type`, `created_at`, `updated_at`) VALUES
(9, 'App\\Models\\Interview', 9, 7, 7, 'Interview', '2025-04-03 09:10:09', '2025-04-03 09:10:09'),
(10, 'App\\Models\\Interview', 9, 7, 7, 'Interview', '2025-04-03 09:10:09', '2025-04-03 09:10:09'),
(14, 'App\\Models\\Interview', 12, 7, 6, 'Interview', '2025-04-03 09:33:01', '2025-04-03 09:33:01'),
(15, 'App\\Models\\Interview', 12, 8, 8, 'Interview', '2025-04-03 09:33:01', '2025-04-03 09:33:01'),
(18, 'App\\Models\\Blog', 3, 9, 10, 'Blogs', '2025-04-03 09:44:55', '2025-04-03 09:44:55'),
(23, 'App\\Models\\Blog', 4, 4, 3, 'Blogs', '2025-04-04 07:08:00', '2025-04-04 07:08:00'),
(42, 'App\\Models\\Blog', 25, 9, 10, 'Blogs', '2025-04-04 07:33:35', '2025-04-04 07:33:35'),
(57, 'App\\Models\\BusinessIdeas', 1, 10, 11, 'Business Ideas', '2025-04-07 08:33:19', '2025-04-07 08:33:19'),
(58, 'App\\Models\\BusinessIdeas', 1, 10, 11, 'Business Ideas', '2025-04-07 08:33:19', '2025-04-07 08:33:19'),
(59, 'App\\Models\\BusinessNews', 1, 5, 4, 'Business News', '2025-04-07 08:35:40', '2025-04-07 08:35:40'),
(60, 'App\\Models\\BusinessNews', 1, 11, 12, 'Business News', '2025-04-07 08:35:40', '2025-04-07 08:35:40'),
(61, 'App\\Models\\BusinessNews', 1, 12, 13, 'Business News', '2025-04-07 08:35:40', '2025-04-07 08:35:40'),
(62, 'App\\Models\\BusinessIdeas', 2, 10, 11, 'Business Ideas', '2025-04-07 08:43:42', '2025-04-07 08:43:42'),
(64, 'App\\Models\\BusinessNews', 2, 5, 4, 'Business News', '2025-04-07 09:36:04', '2025-04-07 09:36:04'),
(65, 'App\\Models\\Resource', 6, 14, 14, 'Resources', '2025-04-07 09:49:08', '2025-04-07 09:49:08'),
(67, 'App\\Models\\Blog', 29, 4, 3, 'Blogs', '2025-04-09 07:26:35', '2025-04-09 07:26:35'),
(69, 'App\\Models\\Blog', 30, 9, 10, 'Blogs', '2025-04-09 08:03:28', '2025-04-09 08:03:28'),
(77, 'App\\Models\\SuccessStories', 2, 3, 5, 'Success Stories', '2025-04-09 09:47:59', '2025-04-09 09:47:59'),
(81, 'App\\Models\\Courses', 3, 1, 17, 'Courses', '2025-04-10 07:09:02', '2025-04-10 07:09:02'),
(90, 'App\\Models\\Blog', 31, 4, 3, 'Blogs', '2025-04-10 07:20:37', '2025-04-10 07:20:37'),
(91, 'App\\Models\\Blog', 31, 9, 10, 'Blogs', '2025-04-10 07:20:37', '2025-04-10 07:20:37'),
(92, 'App\\Models\\Courses', 5, 15, 15, 'Courses', '2025-04-10 09:36:16', '2025-04-10 09:36:16'),
(93, 'App\\Models\\Courses', 2, 15, 16, 'Courses', '2025-04-14 03:01:39', '2025-04-14 03:01:39'),
(101, 'App\\Models\\Courses', 1, 1, 1, 'Courses', '2025-04-14 03:36:11', '2025-04-14 03:36:11'),
(102, 'App\\Models\\Courses', 1, 15, 15, 'Courses', '2025-04-14 03:36:11', '2025-04-14 03:36:11'),
(110, 'App\\Models\\Interview', 11, 8, 9, 'Interview', '2025-04-14 04:54:26', '2025-04-14 04:54:26'),
(112, 'App\\Models\\Blog', 32, 9, 10, 'Blogs', '2025-04-14 05:21:35', '2025-04-14 05:21:35'),
(113, 'App\\Models\\Blog', 33, 4, 3, 'Blogs', '2025-04-14 05:22:21', '2025-04-14 05:22:21'),
(114, 'App\\Models\\Blog', 34, 9, 10, 'Blogs', '2025-04-14 05:23:21', '2025-04-14 05:23:21'),
(118, 'App\\Models\\Book', 1, 17, 20, 'Book', '2025-04-14 10:28:08', '2025-04-14 10:28:08'),
(119, 'App\\Models\\Book', 1, 17, 20, 'Book', '2025-04-14 10:28:08', '2025-04-14 10:28:08'),
(120, 'App\\Models\\Courses', 4, 1, 18, 'Courses', '2025-04-14 10:31:10', '2025-04-14 10:31:10'),
(121, 'App\\Models\\Interview', 13, 7, 6, 'Interview', '2025-04-14 10:35:13', '2025-04-14 10:35:13'),
(122, 'App\\Models\\Interview', 14, 7, 6, 'Interview', '2025-04-14 10:37:13', '2025-04-14 10:37:13'),
(123, 'App\\Models\\Interview', 2, 7, 7, 'Interview', '2025-04-16 10:40:21', '2025-04-16 10:40:21'),
(124, 'App\\Models\\Interview', 3, 4, 3, 'Interview', '2025-04-16 10:48:02', '2025-04-16 10:48:02'),
(125, 'App\\Models\\SuccessStories', 1, 3, 5, 'Success Stories', '2025-04-16 10:48:13', '2025-04-16 10:48:13'),
(126, 'App\\Models\\Blog', 1, 4, 3, 'Blogs', '2025-04-16 10:48:45', '2025-04-16 10:48:45');

-- --------------------------------------------------------

--
-- Table structure for table `news_letter_subscriptions`
--

CREATE TABLE `news_letter_subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `otps`
--

CREATE TABLE `otps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `otp` varchar(10) NOT NULL,
  `expire_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `otps`
--

INSERT INTO `otps` (`id`, `user_id`, `otp`, `expire_at`, `created_at`, `updated_at`) VALUES
(15, 21, '353823', '2025-05-07 08:51:53', '2025-05-07 08:41:53', '2025-05-07 08:41:53');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view_dashboard', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(2, 'manage_users', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(3, 'view_users', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(4, 'edit_users', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(5, 'delete_users', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(6, 'manage_categories', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(7, 'view_categories', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(8, 'edit_categories', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(9, 'delete_categories', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(10, 'manage_subcategories', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(11, 'view_subcategories', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(12, 'edit_subcategories', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(13, 'delete_subcategories', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(14, 'manage_interviews', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(15, 'view_interviews', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(16, 'edit_interviews', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(17, 'delete_interviews', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(18, 'manage_business_ideas', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(19, 'view_business_ideas', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(20, 'edit_business_ideas', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(21, 'delete_business_ideas', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(22, 'manage_business_news', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(23, 'view_business_news', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(24, 'edit_business_news', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(25, 'delete_business_news', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(26, 'manage_success_stories', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(27, 'view_success_stories', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(28, 'edit_success_stories', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(29, 'delete_success_stories', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(30, 'view_blogs', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(31, 'edit_blogs', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(32, 'delete_blogs', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(33, 'manage_resources', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(34, 'view_resources', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(35, 'edit_resources', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(36, 'delete_resources', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(37, 'manage_courses', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(38, 'view_courses', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(39, 'edit_courses', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(40, 'delete_courses', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(41, 'manage_about_us', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(42, 'view_about_us', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(43, 'edit_about_us', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(44, 'delete_about_us', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(45, 'manage_privacy_policy', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(46, 'view_privacy_policy', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(47, 'edit_privacy_policy', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(48, 'delete_privacy_policy', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(49, 'manage_basic_setting', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(50, 'view_basic_setting', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(51, 'edit_basic_setting', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(52, 'delete_basic_setting', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(53, 'settings', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(54, 'view_settings', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(55, 'edit_settings', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(56, 'delete_settings', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(57, 'manage_meta_tags', 'web', '2025-03-12 07:29:55', '2025-03-12 07:29:55'),
(58, 'view_meta_tags', 'web', '2025-03-12 07:29:56', '2025-03-12 07:29:56'),
(59, 'edit_meta_tags', 'web', '2025-03-12 07:29:56', '2025-03-12 07:29:56'),
(60, 'delete_meta_tags', 'web', '2025-03-12 07:29:56', '2025-03-12 07:29:56'),
(61, 'manage_roles_and_permission', 'web', '2025-03-12 07:29:56', '2025-03-12 07:29:56'),
(62, 'view_roles_and_permission', 'web', '2025-03-12 07:29:56', '2025-03-12 07:29:56'),
(63, 'edit_roles_and_permission', 'web', '2025-03-12 07:29:56', '2025-03-12 07:29:56'),
(64, 'delete_roles_and_permission', 'web', '2025-03-12 07:29:56', '2025-03-12 07:29:56'),
(65, 'create_interviews', 'web', '2025-03-19 02:23:55', '2025-03-19 02:23:55'),
(66, 'create_business_ideas', 'web', '2025-03-19 02:25:06', '2025-03-19 02:25:06'),
(67, 'create_business_news', 'web', '2025-03-19 02:25:23', '2025-03-19 02:25:23'),
(68, 'create_categories', 'web', '2025-03-19 02:25:40', '2025-03-19 02:25:40'),
(69, 'create_courses', 'web', '2025-03-19 02:25:50', '2025-03-19 02:25:50'),
(70, 'create_resources', 'web', '2025-03-19 02:26:43', '2025-03-19 02:26:43'),
(71, 'create_subcategories', 'web', '2025-03-19 02:26:56', '2025-03-19 02:26:56'),
(72, 'create_success_stories', 'web', '2025-03-19 02:27:13', '2025-03-19 02:27:13'),
(73, 'login_as_user', 'web', '2025-04-09 08:35:58', '2025-04-09 08:35:58'),
(74, 'manage_book', 'web', '2025-04-14 09:55:23', '2025-04-14 09:55:23'),
(75, 'view_book', 'web', '2025-04-14 09:55:50', '2025-04-14 09:55:50'),
(76, 'edit_book', 'web', '2025-04-14 09:56:04', '2025-04-14 09:56:04'),
(77, 'delete_book', 'web', '2025-04-14 09:56:17', '2025-04-14 09:56:17'),
(78, 'create_book', 'web', '2025-04-14 09:58:05', '2025-04-14 09:58:05'),
(79, 'manage_faqs', 'web', '2025-04-18 05:29:24', '2025-04-18 05:29:24'),
(80, 'create_faqs', 'web', '2025-04-18 05:30:28', '2025-04-18 05:30:28'),
(81, 'edit_faqs', 'web', '2025-04-18 05:30:36', '2025-04-18 05:30:36'),
(82, 'delete_faqs', 'web', '2025-04-18 05:30:45', '2025-04-18 05:30:45');

-- --------------------------------------------------------

--
-- Table structure for table `post_tag`
--

CREATE TABLE `post_tag` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `privacy_policies`
--

CREATE TABLE `privacy_policies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `term_and_condition_heading_one` varchar(255) DEFAULT NULL,
  `term_and_condition_description_one` text DEFAULT NULL,
  `term_and_condition_heading_two` varchar(255) DEFAULT NULL,
  `term_and_condition_description_two` text DEFAULT NULL,
  `term_and_condition_heading_three` varchar(255) DEFAULT NULL,
  `term_and_condition_description_three` text DEFAULT NULL,
  `privacy_policy_heading_one` varchar(255) DEFAULT NULL,
  `privacy_policy_description_one` text DEFAULT NULL,
  `privacy_policy_heading_two` varchar(255) DEFAULT NULL,
  `privacy_policy_description_two` text DEFAULT NULL,
  `privacy_policy_heading_three` varchar(255) DEFAULT NULL,
  `privacy_policy_description_three` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `related_faqs`
--

CREATE TABLE `related_faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `question` varchar(255) DEFAULT NULL,
  `module_id` varchar(255) DEFAULT NULL,
  `answer` text DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `related_faqs`
--

INSERT INTO `related_faqs` (`id`, `type`, `question`, `module_id`, `answer`, `slug`, `created_at`, `updated_at`) VALUES
(2, 'Interviews', 'fdfdfdsf', '2', '<p>fdsfdfdfdsczfdfdsfdfdfdfdfdsfdfdsfdffdfffdfffdfdfdsfdfdsf</p>\r\n<p>dfdsfdsfdsfdfdsfdsfdfds</p>\r\n<p>fdfdsfdfdfdfdsfdsfdsfdsfdsfdsfdsfdfffffffffffffffffffffffff</p>\r\n<p>dddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddd</p>\r\n<p>sdddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddd</p>', 'fdsff', '2025-04-18 06:02:51', '2025-04-18 07:23:03'),
(3, 'Book', 'fdsfdfds', '1', '<p>fdsfdsfdsf</p>', 'dfdsfdfds', '2025-04-18 06:08:43', '2025-04-18 06:08:43'),
(4, 'Interviews', 'dsfdsfdsfdsf', '2', '<p>dsfdffdsf</p>', 'dfdsfdsfdfdsf', '2025-04-18 07:24:27', '2025-04-18 07:24:27');

-- --------------------------------------------------------

--
-- Table structure for table `related_items`
--

CREATE TABLE `related_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_type` varchar(255) NOT NULL,
  `parent_id` bigint(20) UNSIGNED NOT NULL,
  `related_type` varchar(255) NOT NULL,
  `related_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `related_items`
--

INSERT INTO `related_items` (`id`, `parent_type`, `parent_id`, `related_type`, `related_id`, `created_at`, `updated_at`) VALUES
(2, 'App\\Models\\Blog', 1, 'App\\Models\\Interview', 1, '2025-03-18 02:11:23', '2025-03-18 02:11:23'),
(4, 'App\\Models\\Blog', 1, 'App\\Models\\SuccessStories', 1, '2025-03-18 04:40:48', '2025-03-18 04:40:48'),
(5, 'App\\Models\\Blog', 1, 'App\\Models\\BusinessIdeas', 1, '2025-03-18 04:47:53', '2025-03-18 04:47:53'),
(6, 'App\\Models\\Blog', 1, 'App\\Models\\Courses', 1, '2025-03-18 04:48:10', '2025-03-18 04:48:10'),
(7, 'App\\Models\\Blog', 1, 'App\\Models\\BusinessNews', 2, '2025-03-18 04:48:24', '2025-03-18 04:48:24'),
(8, 'App\\Models\\BusinessIdeas', 1, 'App\\Models\\Interview', 1, '2025-03-18 05:17:53', '2025-03-18 05:17:53'),
(9, 'App\\Models\\Interview', 1, 'App\\Models\\SuccessStories', 1, '2025-03-18 06:06:10', '2025-03-18 06:06:10'),
(10, 'App\\Models\\Interview', 1, 'App\\Models\\Blog', 1, '2025-03-18 06:07:01', '2025-03-18 06:07:01'),
(12, 'App\\Models\\BusinessIdeas', 1, 'App\\Models\\BusinessNews', 1, '2025-03-18 06:09:46', '2025-03-18 06:09:46'),
(13, 'App\\Models\\BusinessIdeas', 1, 'App\\Models\\BusinessNews', 2, '2025-03-18 06:09:46', '2025-03-18 06:09:46'),
(14, 'App\\Models\\BusinessNews', 2, 'App\\Models\\Courses', 1, '2025-03-18 06:12:22', '2025-03-18 06:12:22'),
(15, 'App\\Models\\Interview', 1, 'App\\Models\\Courses', 1, '2025-03-19 05:16:47', '2025-03-19 05:16:47'),
(16, 'App\\Models\\Resource', 1, 'App\\Models\\Interview', 1, '2025-03-25 00:39:56', '2025-03-25 00:39:56'),
(17, 'App\\Models\\Resource', 1, 'App\\Models\\Interview', 2, '2025-03-25 00:39:56', '2025-03-25 00:39:56'),
(18, 'App\\Models\\Resource', 1, 'App\\Models\\Blog', 1, '2025-03-25 00:40:04', '2025-03-25 00:40:04'),
(19, 'App\\Models\\Interview', 13, 'App\\Models\\Courses', 1, '2025-04-07 05:18:54', '2025-04-07 05:18:54'),
(20, 'App\\Models\\Interview', 13, 'App\\Models\\Courses', 2, '2025-04-07 05:18:54', '2025-04-07 05:18:54'),
(21, 'App\\Models\\Interview', 3, 'App\\Models\\SuccessStories', 1, '2025-04-09 09:54:12', '2025-04-09 09:54:12'),
(22, 'App\\Models\\Interview', 3, 'App\\Models\\SuccessStories', 2, '2025-04-09 09:54:12', '2025-04-09 09:54:12'),
(25, 'App\\Models\\Interview', 3, 'App\\Models\\Courses', 3, '2025-04-10 07:09:23', '2025-04-10 07:09:23'),
(26, 'App\\Models\\Interview', 3, 'App\\Models\\Courses', 5, '2025-04-10 07:12:56', '2025-04-10 07:12:56'),
(27, 'App\\Models\\SuccessStories', 1, 'App\\Models\\Blog', 2, '2025-04-10 10:23:40', '2025-04-10 10:23:40'),
(28, 'App\\Models\\Interview', 3, 'App\\Models\\Interview', 1, '2025-04-14 02:30:44', '2025-04-14 02:30:44'),
(29, 'App\\Models\\Interview', 3, 'App\\Models\\Interview', 2, '2025-04-14 05:42:55', '2025-04-14 05:42:55');

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `resources`
--

CREATE TABLE `resources` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` varchar(255) DEFAULT NULL,
  `subcategory_id` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `region` varchar(255) DEFAULT NULL,
  `video_link` varchar(255) DEFAULT NULL,
  `views` int(11) NOT NULL DEFAULT 0,
  `likes` int(11) NOT NULL DEFAULT 0,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `payment_type` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `document_name` varchar(255) DEFAULT NULL,
  `document` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `resources`
--

INSERT INTO `resources` (`id`, `user_id`, `title`, `slug`, `content`, `image`, `category_id`, `subcategory_id`, `type`, `region`, `video_link`, `views`, `likes`, `status`, `published_at`, `payment_type`, `price`, `document_name`, `document`, `meta_title`, `meta_description`, `meta_keywords`, `created_at`, `updated_at`) VALUES
(2, '1', 'one', 'one', '<p>one</p>', 'http://127.0.0.1:8000/storage/images/67daa74e844ac_1742382926.png', '1', '1', 'Latest', 'South America', 'https://www.youtube.com/watch?v=Vd7F5VHz5BI&list=RD-2RAq5o5pwc&index=4', 3, 0, 'published', NULL, 'Paid', '200', 'one', 'http://127.0.0.1:8000/storage/documents/67daa74e87d4f_1742382926.docx', 't', 'test', 'test', '2025-03-19 06:15:26', '2025-06-11 07:46:56'),
(3, '1', 't', 'ttttt', '<p>t</p>', 'http://127.0.0.1:8000/storage/images/67ee9f25976e5_1743691557.jpg', '14', '', 'Latest', 'Asia', 'https://www.youtube.com/watch?v=Vd7F5VHz5BI&list=RD-2RAq5o5pwc&index=4', 1, 0, 'published', NULL, 'Paid', '200', 'document name', 'http://127.0.0.1:8000/storage/documents/67ee9f259a331_1743691557.docx', 't', 't', 't', '2025-04-03 09:45:57', '2025-04-04 05:31:38'),
(6, '1', 't', 't', '<p>t</p>', 'http://127.0.0.1:8000/storage/images/67eea03e19c67_1743691838.png', '14', '14', 'Popular', 'All', 'https://www.youtube.com/watch?v=Vd7F5VHz5BI&amp;list=RD-2RAq5o5pwc&amp;index=4', 3, 0, 'published', NULL, 'Free', '200', 'document name', 'http://127.0.0.1:8000/storage/documents/67eea03e1cc05_1743691838.docx', 't', 't', 't', '2025-04-03 09:50:38', '2025-06-11 07:47:19');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'super_admin', 'web', '2025-03-12 07:29:56', '2025-03-12 07:29:56'),
(2, 'admin', 'web', '2025-03-12 07:29:56', '2025-03-12 07:29:56'),
(3, 'user', 'web', '2025-03-12 07:29:56', '2025-03-12 07:29:56');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 2),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(6, 2),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(10, 2),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(14, 2),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(18, 2),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(22, 2),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(26, 2),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(30, 2),
(31, 1),
(31, 2),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1),
(41, 1),
(42, 1),
(43, 1),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(48, 1),
(49, 1),
(50, 1),
(51, 1),
(52, 1),
(53, 1),
(54, 1),
(55, 1),
(56, 1),
(57, 1),
(58, 1),
(59, 1),
(60, 1),
(61, 1),
(62, 1),
(63, 1),
(64, 1),
(65, 1),
(66, 1),
(67, 1),
(68, 1),
(69, 1),
(70, 1),
(71, 1),
(72, 1),
(73, 1),
(74, 1),
(75, 1),
(76, 1),
(77, 1),
(78, 1),
(79, 1),
(80, 1),
(81, 1),
(82, 1);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('U3Jzfxn5gGPSPoDAWzUZ0UFwY1uqiII2JVSbTyyo', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUTBFMWVhMVhXWG11V0hWWTFPanJhajhSaFo1OTZEYVhKNHdBSzhzdCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZXNvdXJjZS90YWcvdGFnLXR3byI7fX0=', 1749646341);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `main_heading_one` varchar(255) DEFAULT NULL,
  `main_heading_two` varchar(255) DEFAULT NULL,
  `main_description` varchar(255) DEFAULT NULL,
  `industries_heading_one` varchar(255) DEFAULT NULL,
  `industries_heading_two` varchar(255) DEFAULT NULL,
  `industries_description` varchar(255) DEFAULT NULL,
  `our_community_heading_one` varchar(255) DEFAULT NULL,
  `our_community_heading_two` varchar(255) DEFAULT NULL,
  `our_community_description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

CREATE TABLE `sub_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`id`, `category_id`, `name`, `slug`, `type`, `description`, `created_at`, `updated_at`) VALUES
(1, '1', 'sub one', NULL, NULL, NULL, '2025-03-13 04:06:30', '2025-03-13 04:06:30'),
(2, '2', 'sub 1', NULL, NULL, NULL, '2025-03-14 04:16:11', '2025-03-14 04:16:11'),
(3, '4', 'sub 2', NULL, 'Blogs', NULL, '2025-03-14 04:16:19', '2025-03-24 04:58:52'),
(4, '5', 'sub 6', 'sub-6', 'Business News', NULL, '2025-03-24 04:53:48', '2025-03-24 04:53:48'),
(5, '3', 'sub success story', 'sub-success-story', 'Success Stories', '<p>test</p>', '2025-03-25 04:40:27', '2025-04-03 08:12:06'),
(6, '7', 'interviews subcat one', 'interviews-subcat-one', 'Interviews', NULL, '2025-03-26 06:06:09', '2025-03-26 06:06:09'),
(7, '7', 'interviews subcat two', 'interviews-subcat-two', 'Interviews', NULL, '2025-03-26 06:06:23', '2025-03-26 06:06:23'),
(8, '8', 'interviews subcat two', 'interviews-subcat-two-1', 'Interviews', NULL, '2025-03-26 06:07:57', '2025-03-26 06:08:22'),
(9, '8', 'interviews subcat two', 'interviews-subcat-two-2', 'Interviews', NULL, '2025-03-26 06:08:36', '2025-03-26 06:08:36'),
(10, '9', 'sub blog2', 'sub-blog2', 'Blogs', NULL, '2025-03-27 06:41:41', '2025-03-27 06:41:41'),
(11, '10', 'business ideas sub1', 'business-ideas-sub1', 'Business Ideas', NULL, '2025-03-27 07:40:43', '2025-03-27 07:40:43'),
(12, '11', 'business news sub 1', 'business-news-sub-1', 'Business News', NULL, '2025-03-28 04:35:20', '2025-03-28 04:35:20'),
(13, '12', 'business news sub 12', 'business-news-sub-12', 'Business News', NULL, '2025-03-28 04:35:40', '2025-03-28 04:35:40'),
(14, '14', 'sub', 'sub', 'Resources', '<p>t</p>', '2025-04-03 09:47:58', '2025-04-03 09:47:58'),
(15, '15', 'subcat one', 'subcat-one', 'Courses', NULL, '2025-04-04 04:05:46', '2025-04-04 04:11:02'),
(16, '15', 'subcat-two', 'subcat-two', 'Courses', NULL, '2025-04-04 04:06:16', '2025-04-04 04:06:16'),
(17, '1', 'subcat two of cat one', 'subcat-two-of-cat-one', 'Courses', NULL, '2025-04-04 04:06:56', '2025-04-04 04:06:56'),
(18, '1', 'sub one one test', 'sub-one-one-test', 'Courses', NULL, '2025-04-04 04:14:03', '2025-04-04 04:14:03'),
(20, '17', 'sub book 1', 'sub-book-1', 'Book', '<p>f</p>', '2025-04-14 10:09:06', '2025-04-14 10:09:06');

-- --------------------------------------------------------

--
-- Table structure for table `success_stories`
--

CREATE TABLE `success_stories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` varchar(255) DEFAULT NULL,
  `subcategory_id` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `region` varchar(255) DEFAULT NULL,
  `video_link` varchar(255) DEFAULT NULL,
  `video_thumbnail` varchar(255) DEFAULT NULL,
  `views` int(11) NOT NULL DEFAULT 0,
  `likes` int(11) NOT NULL DEFAULT 0,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `success_stories`
--

INSERT INTO `success_stories` (`id`, `user_id`, `title`, `slug`, `content`, `image`, `category_id`, `subcategory_id`, `type`, `region`, `video_link`, `video_thumbnail`, `views`, `likes`, `status`, `published_at`, `meta_title`, `meta_description`, `meta_keywords`, `created_at`, `updated_at`) VALUES
(1, '3', 'd', 'd', '<p>d</p>', 'http://127.0.0.1:8000/storage/images/67ffd13d8702a_1744818493.jpg', '3', '5', 'Popular', 'Europe', 'https://www.youtube.com/shorts/-2qUx9AMCdo', NULL, 0, 0, 'draft', '2025-03-13 01:52:11', NULL, NULL, NULL, '2025-03-13 01:52:11', '2025-04-16 10:48:13'),
(2, '1', 'r', 'r', '<p><strong>Windows</strong>&nbsp;10\'s&nbsp;<strong>screen</strong>&nbsp;capture tool is part of the Xbox Game Bar. Despite what the name implies, the Game Bar is for more than just gaming. In this guide, we\'ll be using it to make&nbsp;<strong>screen recordings.</strong>&nbsp;The tool will capture a video of your screen in H.264 MP4 format. Screen recording&nbsp;<strong>is</strong> part of the \"Capture\" widget, which is accessed through the Game Ba...</p>\r\n<p><img src=\"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAD0AAAA+CAYAAACY9hNHAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAPiSURBVHgB7ZtLcttGEIb/7hFTlTgLZptFDO6ysQWdQNDOkrOgTxDpBHJOIOsEkU4Q+QTmxkp2pk4QqHIAwMkBwlTFiV+Ydg8osvgQRIIiKRLjbyGAAKHCz+6Z6ZnpJiyBJIzqeF8LYEzIZOoWUu/dY1DHik0h0sHG27gRtztYMIQFkHz/KOAvTJNItgUU6aV6icc7BGmL0IXlrNWIf0sxZ+Ym2llzw351KESRABHmR0xWTjNj2/P6AW4tOgnVqtYc6n/aRzmLlkZf9iyj7Pi24mcW3bOsJXqGJUOCk4yz01nFzyQ6ebDbZOZfsGDLTiBVtz/+7o/zM5SklGhnXWPvHQnhKVaErtXfHJfp9acWnbddMS/0NMTqkVrKdqZ196lEXwl+pacBVpephU8UnYR7IQs5wXfZfqelY0lU+Hl805f4pptdC5Nz6XUQ7Ki793XvfdOXCi29Ji5dhLr6m62izq3Q0kaMG5ICrCeBkXsvim5eK/qvh3tHcw4ll457/+Th7rVD65h7X7l1goqgHdvWaMc2ZumrsbgyGKGfR68NiU4e7O1jNYOPmcndPNxtDl4bEs1MR6ggLDxk7b7oKysHqCZBEv4Q9T70RRumH1FhjEjfi/Peu2o9dhE1luDb389fdy1tTRMe8C7DgTvmoplQadfuYYi23ZGSsKlB+oe/4Qkak3/DyD5G8IovI11rt5UKRiZiSTcciDfhEdqu7zMPbLH4gIalIeu+UgC/qOtoRQH8ImB4yGfRvsACSeEXqevIFr7zv0qIE23FXsIjROQfbdOUwi9iDcg4hk+wqGiz0YZX/N/mRtzq6JpRG36Qp2zl43QmcgEP0E77uTt2gxO2Z/ABllZ+cH/c7n3VXVzH534eWj8MzYiOUWGY5HnvfGjX8vXmY7f2HaB6pPcvXzZ6H4YmHJboJ1QQIhny4rH96T83H79a9w35QVRLHFy+3Bq8Nja1zEgqZW2h7MnotTHRbtfeEiohXJvrtcmzhdlF6+7mbohSt9657l7hyklGNecWKdaTVN36oOhmoWgXk7u0Q6yf8InpkjeukbkHLYmz+Lqsrrg0ySeT8kO9TIidajW0a/GVdvW4TOrz1EvAXeG1LSt0ihVC3flU95x3ypQ2zFbOEO7ts+TpVwHuDm2/9qAR/9oq+dxtClceBbAbT3X2coglY/MZ4b8nsxauzaVECdY8W0LeSseKTg/ZntxZidIo3cRyjkjokOaYaukiKyG6uI1lR1lM2aEb4mCaIrRNkAglyw4F1Nbp4IVFraVBUoo5sxDRo+QFpvjaWb+uC+2BtQMFpkwdC3EW1PX3/9JlFJh+AphPl9rwajuYAAAAAElFTkSuQmCC\"></p>\r\n<p><strong>Windows</strong>&nbsp;10\'s&nbsp;<strong>screen</strong>&nbsp;capture tool is part of the Xbox Game Bar. Despite what the name implies, the Game Bar is for more than just gaming. In this guide, we\'ll be using it to make&nbsp;<strong>screen recordings.</strong>&nbsp;The tool will capture a video of your screen in H.264 MP4 format. Screen recording&nbsp;<strong>is</strong> part of the \"Capture\" widget, which is accessed through the Game Ba...</p>\r\n<p><img src=\"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAD0AAAA+CAYAAACY9hNHAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAPiSURBVHgB7ZtLcttGEIb/7hFTlTgLZptFDO6ysQWdQNDOkrOgTxDpBHJOIOsEkU4Q+QTmxkp2pk4QqHIAwMkBwlTFiV+Ydg8osvgQRIIiKRLjbyGAAKHCz+6Z6ZnpJiyBJIzqeF8LYEzIZOoWUu/dY1DHik0h0sHG27gRtztYMIQFkHz/KOAvTJNItgUU6aV6icc7BGmL0IXlrNWIf0sxZ+Ym2llzw351KESRABHmR0xWTjNj2/P6AW4tOgnVqtYc6n/aRzmLlkZf9iyj7Pi24mcW3bOsJXqGJUOCk4yz01nFzyQ6ebDbZOZfsGDLTiBVtz/+7o/zM5SklGhnXWPvHQnhKVaErtXfHJfp9acWnbddMS/0NMTqkVrKdqZ196lEXwl+pacBVpephU8UnYR7IQs5wXfZfqelY0lU+Hl805f4pptdC5Nz6XUQ7Ki793XvfdOXCi29Ji5dhLr6m62izq3Q0kaMG5ICrCeBkXsvim5eK/qvh3tHcw4ll457/+Th7rVD65h7X7l1goqgHdvWaMc2ZumrsbgyGKGfR68NiU4e7O1jNYOPmcndPNxtDl4bEs1MR6ggLDxk7b7oKysHqCZBEv4Q9T70RRumH1FhjEjfi/Peu2o9dhE1luDb389fdy1tTRMe8C7DgTvmoplQadfuYYi23ZGSsKlB+oe/4Qkak3/DyD5G8IovI11rt5UKRiZiSTcciDfhEdqu7zMPbLH4gIalIeu+UgC/qOtoRQH8ImB4yGfRvsACSeEXqevIFr7zv0qIE23FXsIjROQfbdOUwi9iDcg4hk+wqGiz0YZX/N/mRtzq6JpRG36Qp2zl43QmcgEP0E77uTt2gxO2Z/ABllZ+cH/c7n3VXVzH534eWj8MzYiOUWGY5HnvfGjX8vXmY7f2HaB6pPcvXzZ6H4YmHJboJ1QQIhny4rH96T83H79a9w35QVRLHFy+3Bq8Nja1zEgqZW2h7MnotTHRbtfeEiohXJvrtcmzhdlF6+7mbohSt9657l7hyklGNecWKdaTVN36oOhmoWgXk7u0Q6yf8InpkjeukbkHLYmz+Lqsrrg0ySeT8kO9TIidajW0a/GVdvW4TOrz1EvAXeG1LSt0ihVC3flU95x3ypQ2zFbOEO7ts+TpVwHuDm2/9qAR/9oq+dxtClceBbAbT3X2coglY/MZ4b8nsxauzaVECdY8W0LeSseKTg/ZntxZidIo3cRyjkjokOaYaukiKyG6uI1lR1lM2aEb4mCaIrRNkAglyw4F1Nbp4IVFraVBUoo5sxDRo+QFpvjaWb+uC+2BtQMFpkwdC3EW1PX3/9JlFJh+AphPl9rwajuYAAAAAElFTkSuQmCC\" width=\"236\" height=\"240\"> <strong>Windows</strong>&nbsp;10\'s&nbsp;<strong>screen</strong>&nbsp;capture tool is part of the Xbox Game Bar. Despite what the name implies, the Game Bar is for more than just gaming. In this guide, we\'ll be using it to make&nbsp;<strong>screen recordings.</strong>&nbsp;The tool will capture a video of your screen in H.264 MP4 format. Screen recording&nbsp;<strong>is</strong> part of the \"Capture\" widget, which is accessed through the Game Ba...</p>\r\n<p><img src=\"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAD0AAAA+CAYAAACY9hNHAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAPiSURBVHgB7ZtLcttGEIb/7hFTlTgLZptFDO6ysQWdQNDOkrOgTxDpBHJOIOsEkU4Q+QTmxkp2pk4QqHIAwMkBwlTFiV+Ydg8osvgQRIIiKRLjbyGAAKHCz+6Z6ZnpJiyBJIzqeF8LYEzIZOoWUu/dY1DHik0h0sHG27gRtztYMIQFkHz/KOAvTJNItgUU6aV6icc7BGmL0IXlrNWIf0sxZ+Ym2llzw351KESRABHmR0xWTjNj2/P6AW4tOgnVqtYc6n/aRzmLlkZf9iyj7Pi24mcW3bOsJXqGJUOCk4yz01nFzyQ6ebDbZOZfsGDLTiBVtz/+7o/zM5SklGhnXWPvHQnhKVaErtXfHJfp9acWnbddMS/0NMTqkVrKdqZ196lEXwl+pacBVpephU8UnYR7IQs5wXfZfqelY0lU+Hl805f4pptdC5Nz6XUQ7Ki793XvfdOXCi29Ji5dhLr6m62izq3Q0kaMG5ICrCeBkXsvim5eK/qvh3tHcw4ll457/+Th7rVD65h7X7l1goqgHdvWaMc2ZumrsbgyGKGfR68NiU4e7O1jNYOPmcndPNxtDl4bEs1MR6ggLDxk7b7oKysHqCZBEv4Q9T70RRumH1FhjEjfi/Peu2o9dhE1luDb389fdy1tTRMe8C7DgTvmoplQadfuYYi23ZGSsKlB+oe/4Qkak3/DyD5G8IovI11rt5UKRiZiSTcciDfhEdqu7zMPbLH4gIalIeu+UgC/qOtoRQH8ImB4yGfRvsACSeEXqevIFr7zv0qIE23FXsIjROQfbdOUwi9iDcg4hk+wqGiz0YZX/N/mRtzq6JpRG36Qp2zl43QmcgEP0E77uTt2gxO2Z/ABllZ+cH/c7n3VXVzH534eWj8MzYiOUWGY5HnvfGjX8vXmY7f2HaB6pPcvXzZ6H4YmHJboJ1QQIhny4rH96T83H79a9w35QVRLHFy+3Bq8Nja1zEgqZW2h7MnotTHRbtfeEiohXJvrtcmzhdlF6+7mbohSt9657l7hyklGNecWKdaTVN36oOhmoWgXk7u0Q6yf8InpkjeukbkHLYmz+Lqsrrg0ySeT8kO9TIidajW0a/GVdvW4TOrz1EvAXeG1LSt0ihVC3flU95x3ypQ2zFbOEO7ts+TpVwHuDm2/9qAR/9oq+dxtClceBbAbT3X2coglY/MZ4b8nsxauzaVECdY8W0LeSseKTg/ZntxZidIo3cRyjkjokOaYaukiKyG6uI1lR1lM2aEb4mCaIrRNkAglyw4F1Nbp4IVFraVBUoo5sxDRo+QFpvjaWb+uC+2BtQMFpkwdC3EW1PX3/9JlFJh+AphPl9rwajuYAAAAAElFTkSuQmCC\" width=\"275\" height=\"280\">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; dsfdsffdsfsfsffdsfdsfdsfdsfds &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <img src=\"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAD0AAAA+CAYAAACY9hNHAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAPiSURBVHgB7ZtLcttGEIb/7hFTlTgLZptFDO6ysQWdQNDOkrOgTxDpBHJOIOsEkU4Q+QTmxkp2pk4QqHIAwMkBwlTFiV+Ydg8osvgQRIIiKRLjbyGAAKHCz+6Z6ZnpJiyBJIzqeF8LYEzIZOoWUu/dY1DHik0h0sHG27gRtztYMIQFkHz/KOAvTJNItgUU6aV6icc7BGmL0IXlrNWIf0sxZ+Ym2llzw351KESRABHmR0xWTjNj2/P6AW4tOgnVqtYc6n/aRzmLlkZf9iyj7Pi24mcW3bOsJXqGJUOCk4yz01nFzyQ6ebDbZOZfsGDLTiBVtz/+7o/zM5SklGhnXWPvHQnhKVaErtXfHJfp9acWnbddMS/0NMTqkVrKdqZ196lEXwl+pacBVpephU8UnYR7IQs5wXfZfqelY0lU+Hl805f4pptdC5Nz6XUQ7Ki793XvfdOXCi29Ji5dhLr6m62izq3Q0kaMG5ICrCeBkXsvim5eK/qvh3tHcw4ll457/+Th7rVD65h7X7l1goqgHdvWaMc2ZumrsbgyGKGfR68NiU4e7O1jNYOPmcndPNxtDl4bEs1MR6ggLDxk7b7oKysHqCZBEv4Q9T70RRumH1FhjEjfi/Peu2o9dhE1luDb389fdy1tTRMe8C7DgTvmoplQadfuYYi23ZGSsKlB+oe/4Qkak3/DyD5G8IovI11rt5UKRiZiSTcciDfhEdqu7zMPbLH4gIalIeu+UgC/qOtoRQH8ImB4yGfRvsACSeEXqevIFr7zv0qIE23FXsIjROQfbdOUwi9iDcg4hk+wqGiz0YZX/N/mRtzq6JpRG36Qp2zl43QmcgEP0E77uTt2gxO2Z/ABllZ+cH/c7n3VXVzH534eWj8MzYiOUWGY5HnvfGjX8vXmY7f2HaB6pPcvXzZ6H4YmHJboJ1QQIhny4rH96T83H79a9w35QVRLHFy+3Bq8Nja1zEgqZW2h7MnotTHRbtfeEiohXJvrtcmzhdlF6+7mbohSt9657l7hyklGNecWKdaTVN36oOhmoWgXk7u0Q6yf8InpkjeukbkHLYmz+Lqsrrg0ySeT8kO9TIidajW0a/GVdvW4TOrz1EvAXeG1LSt0ihVC3flU95x3ypQ2zFbOEO7ts+TpVwHuDm2/9qAR/9oq+dxtClceBbAbT3X2coglY/MZ4b8nsxauzaVECdY8W0LeSseKTg/ZntxZidIo3cRyjkjokOaYaukiKyG6uI1lR1lM2aEb4mCaIrRNkAglyw4F1Nbp4IVFraVBUoo5sxDRo+QFpvjaWb+uC+2BtQMFpkwdC3EW1PX3/9JlFJh+AphPl9rwajuYAAAAAElFTkSuQmCC\" width=\"154\" height=\"157\"></p>', 'http://127.0.0.1:8000/storage/images/67ee9d7ed0dce_1743691134.jpg', '3', '5', 'Latest', 'North America', 'https://www.youtube.com/shorts/-2qUx9AMCdo', 'http://127.0.0.1:8000/storage/images/67ee9d7ed410d_1743691134.jpg', 0, 0, 'published', NULL, 'r', 'r', 'r', '2025-04-03 09:38:54', '2025-04-09 09:47:59');

-- --------------------------------------------------------

--
-- Table structure for table `taggables`
--

CREATE TABLE `taggables` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module_type` varchar(255) NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sub_category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `taggables`
--

INSERT INTO `taggables` (`id`, `module_type`, `module_id`, `tag_id`, `category_id`, `sub_category_id`, `type`, `created_at`, `updated_at`) VALUES
(2, 'App\\Models\\Blog', 27, 2, NULL, NULL, 'Blogs', '2025-04-04 07:41:42', '2025-04-04 07:41:42'),
(4, 'App\\Models\\Blog', 27, 1, NULL, NULL, 'Blogs', '2025-04-04 08:13:59', '2025-04-04 08:13:59'),
(5, 'App\\Models\\Interview', 13, 1, NULL, NULL, 'Interviews', '2025-04-04 09:17:07', '2025-04-04 09:17:07'),
(6, 'App\\Models\\Interview', 13, 2, NULL, NULL, 'Interviews', '2025-04-04 09:17:07', '2025-04-04 09:17:07'),
(7, 'App\\Models\\SuccessStories', 2, 1, NULL, NULL, 'Success Stories', '2025-04-04 09:25:01', '2025-04-04 09:25:01'),
(9, 'App\\Models\\BusinessIdeas', 2, 1, NULL, NULL, 'Business Ideas', '2025-04-04 09:25:34', '2025-04-04 09:25:34'),
(10, 'App\\Models\\BusinessIdeas', 2, 2, NULL, NULL, 'Business Ideas', '2025-04-04 09:25:34', '2025-04-04 09:25:34'),
(11, 'App\\Models\\BusinessNews', 1, 1, NULL, NULL, 'Business News', '2025-04-04 09:25:57', '2025-04-04 09:25:57'),
(12, 'App\\Models\\Resource', 1, 2, NULL, NULL, 'Resources', '2025-04-04 09:26:24', '2025-04-04 09:26:24'),
(13, 'App\\Models\\Courses', 1, 1, NULL, NULL, 'Courses', '2025-04-04 09:27:01', '2025-04-04 09:27:01'),
(14, 'App\\Models\\Courses', 1, 2, NULL, NULL, 'Courses', '2025-04-04 09:27:01', '2025-04-04 09:27:01'),
(15, 'App\\Models\\Interview', 11, 1, NULL, NULL, 'Interviews', '2025-04-04 09:27:20', '2025-04-04 09:27:20'),
(16, 'App\\Models\\Interview', 11, 2, NULL, NULL, 'Interviews', '2025-04-04 09:27:20', '2025-04-04 09:27:20'),
(17, 'App\\Models\\BusinessIdeas', 1, 5, NULL, NULL, 'Business Ideas', '2025-04-07 08:33:19', '2025-04-07 08:33:19'),
(18, 'App\\Models\\BusinessNews', 1, 2, NULL, NULL, 'Business News', '2025-04-07 08:35:40', '2025-04-07 08:35:40'),
(19, 'App\\Models\\BusinessNews', 2, 1, NULL, NULL, 'Business News', '2025-04-07 09:05:07', '2025-04-07 09:05:07'),
(20, 'App\\Models\\BusinessNews', 2, 2, NULL, NULL, 'Business News', '2025-04-07 09:05:07', '2025-04-07 09:05:07'),
(21, 'App\\Models\\Resource', 6, 1, NULL, NULL, 'Resources', '2025-04-07 09:49:08', '2025-04-07 09:49:08'),
(22, 'App\\Models\\Resource', 6, 2, NULL, NULL, 'Resources', '2025-04-07 09:49:08', '2025-04-07 09:49:08'),
(23, 'App\\Models\\Blog', 29, 1, NULL, NULL, 'Blogs', '2025-04-09 07:26:35', '2025-04-09 07:26:35'),
(24, 'App\\Models\\Blog', 29, 2, NULL, NULL, 'Blogs', '2025-04-09 07:26:35', '2025-04-09 07:26:35'),
(25, 'App\\Models\\Blog', 30, 1, NULL, NULL, 'Blogs', '2025-04-09 07:34:42', '2025-04-09 07:34:42'),
(26, 'App\\Models\\Blog', 30, 2, NULL, NULL, 'Blogs', '2025-04-09 07:34:42', '2025-04-09 07:34:42'),
(29, 'App\\Models\\Interview', 2, 1, NULL, NULL, 'Interviews', '2025-04-09 09:45:20', '2025-04-09 09:45:20'),
(30, 'App\\Models\\Interview', 2, 2, NULL, NULL, 'Interviews', '2025-04-09 09:45:20', '2025-04-09 09:45:20'),
(31, 'App\\Models\\SuccessStories', 2, 2, NULL, NULL, 'Success Stories', '2025-04-09 09:47:48', '2025-04-09 09:47:48'),
(32, 'App\\Models\\SuccessStories', 1, 1, NULL, NULL, 'Success Stories', '2025-04-09 09:48:23', '2025-04-09 09:48:23'),
(33, 'App\\Models\\SuccessStories', 1, 2, NULL, NULL, 'Success Stories', '2025-04-09 09:48:23', '2025-04-09 09:48:23'),
(34, 'App\\Models\\Interview', 3, 1, NULL, NULL, 'Interviews', '2025-04-09 09:57:04', '2025-04-09 09:57:04'),
(35, 'App\\Models\\Interview', 3, 2, NULL, NULL, 'Interviews', '2025-04-09 09:57:04', '2025-04-09 09:57:04'),
(36, 'App\\Models\\Courses', 3, 1, NULL, NULL, 'Courses', '2025-04-10 07:09:02', '2025-04-10 07:09:02'),
(37, 'App\\Models\\Courses', 3, 2, NULL, NULL, 'Courses', '2025-04-10 07:09:02', '2025-04-10 07:09:02'),
(38, 'App\\Models\\Courses', 4, 1, NULL, NULL, 'Courses', '2025-04-10 07:11:43', '2025-04-10 07:11:43'),
(39, 'App\\Models\\Courses', 4, 2, NULL, NULL, 'Courses', '2025-04-10 07:11:43', '2025-04-10 07:11:43'),
(41, 'App\\Models\\Blog', 31, 5, NULL, NULL, 'Blogs', '2025-04-10 07:19:17', '2025-04-10 07:19:17'),
(42, 'App\\Models\\Courses', 5, 1, NULL, NULL, 'Courses', '2025-04-10 09:36:16', '2025-04-10 09:36:16'),
(43, 'App\\Models\\Courses', 5, 2, NULL, NULL, 'Courses', '2025-04-10 09:36:16', '2025-04-10 09:36:16'),
(44, 'App\\Models\\Courses', 2, 1, NULL, NULL, 'Courses', '2025-04-10 09:37:02', '2025-04-10 09:37:02'),
(45, 'App\\Models\\Courses', 2, 2, NULL, NULL, 'Courses', '2025-04-10 09:37:02', '2025-04-10 09:37:02'),
(46, 'App\\Models\\Blog', 32, 2, NULL, NULL, 'Blogs', '2025-04-14 05:21:35', '2025-04-14 05:21:35'),
(47, 'App\\Models\\Blog', 32, 1, NULL, NULL, 'Blogs', '2025-04-14 05:21:35', '2025-04-14 05:21:35'),
(48, 'App\\Models\\Blog', 33, 1, NULL, NULL, 'Blogs', '2025-04-14 05:22:21', '2025-04-14 05:22:21'),
(49, 'App\\Models\\Blog', 33, 2, NULL, NULL, 'Blogs', '2025-04-14 05:22:21', '2025-04-14 05:22:21'),
(50, 'App\\Models\\Blog', 34, 1, NULL, NULL, 'Blogs', '2025-04-14 05:23:21', '2025-04-14 05:23:21'),
(51, 'App\\Models\\Book', 1, 1, NULL, NULL, 'Book', '2025-04-14 10:13:01', '2025-04-14 10:13:01'),
(52, 'App\\Models\\Book', 1, 2, NULL, NULL, 'Book', '2025-04-14 10:13:01', '2025-04-14 10:13:01'),
(53, 'App\\Models\\Interview', 14, 1, NULL, NULL, 'Interviews', '2025-04-14 10:37:13', '2025-04-14 10:37:13'),
(54, 'App\\Models\\Interview', 14, 2, NULL, NULL, 'Interviews', '2025-04-14 10:37:13', '2025-04-14 10:37:13'),
(55, 'App\\Models\\Blog', 1, 5, NULL, NULL, 'Blogs', '2025-04-16 10:48:45', '2025-04-16 10:48:45');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'tag one', 'tag-one', '2025-04-07 12:03:07', '2025-04-07 12:03:07'),
(2, 'tag two', 'tag-two', '2025-04-04 12:03:07', '2025-04-04 12:03:07'),
(5, '', NULL, '2025-04-07 08:33:19', '2025-04-07 08:33:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'superadmin@gmail.com', 'super_admin', NULL, '$2y$12$pJZNPhwXaxQhAGHWMFah2u.zTiz6b2isiOZLl2B0p/tByZpaB/14u', NULL, '2025-03-12 07:29:56', '2025-03-12 07:29:56'),
(2, 'Admin', 'admin@gmail.com', 'admin', NULL, '$2y$12$Ky6RIt1Tj3EyBx785srmQeuiHBYpierdjPlCLiBPRHMG5705NZAru', NULL, '2025-03-12 07:29:56', '2025-03-12 07:29:56'),
(3, 'User', 'user@gmail.com', 'user', NULL, '$2y$12$uaxh0E44E4Dz2tTaACjHLOuMQD.hjwE9JULCOkrbOzt6ByJUN3tRe', NULL, '2025-03-12 07:29:56', '2025-03-12 07:29:56'),
(4, 'Test User', 'test@example.com', 'user', '2025-03-12 07:29:56', '$2y$12$bYXtLhzgkwrGuLpqXend6.GjY1jZwyrfKR9i0aW.VNIV6RTsw0Xki', 'JIMmUZOJd3', '2025-03-12 07:29:57', '2025-03-12 07:29:57'),
(21, 'juniad Rehman', 'rehmanjunaid215@gmail.com', 'user', '2025-05-07 08:42:45', '$2y$12$XPQr1LLhju9TytsOgO86DeF910jp1ZDFMp3RhFKPsennp5w8niJjy', NULL, '2025-05-07 08:41:53', '2025-05-07 08:42:45');

-- --------------------------------------------------------

--
-- Table structure for table `views`
--

CREATE TABLE `views` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `view_type` varchar(255) NOT NULL,
  `view_id` int(11) NOT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `views`
--

INSERT INTO `views` (`id`, `view_type`, `view_id`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 'business_idea', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-03-13 02:29:23', '2025-03-13 02:29:23'),
(2, 'interview', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-03-14 00:27:10', '2025-03-14 00:27:10'),
(3, 'interview', 1, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Mobile Safari/537.36', '2025-03-14 00:29:45', '2025-03-14 00:29:45'),
(4, 'business_news', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-03-14 00:34:49', '2025-03-14 00:34:49'),
(5, 'business_news', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-03-14 05:15:28', '2025-03-14 05:15:28'),
(6, 'resource', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-03-24 01:18:55', '2025-03-24 01:18:55'),
(7, 'success_story', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-03-25 04:41:04', '2025-03-25 04:41:04'),
(8, 'resource', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-03-25 04:52:29', '2025-03-25 04:52:29'),
(9, 'resource', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-04-04 05:21:01', '2025-04-04 05:21:01'),
(10, 'resource', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-04-04 05:31:38', '2025-04-04 05:31:38'),
(11, 'business_idea', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-04-04 05:34:08', '2025-04-04 05:34:08'),
(12, 'blog', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-04-07 02:35:08', '2025-04-07 02:35:08'),
(13, 'interview', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-04-07 02:45:44', '2025-04-07 02:45:44'),
(14, 'interview', 13, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-04-07 02:57:49', '2025-04-07 02:57:49'),
(15, 'interview', 11, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-04-07 07:44:48', '2025-04-07 07:44:48'),
(16, 'blog', 27, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-04-07 07:47:50', '2025-04-07 07:47:50'),
(17, 'success_story', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-04-07 08:00:44', '2025-04-07 08:00:44'),
(18, 'SuccessStories', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-04-07 08:05:52', '2025-04-07 08:05:52'),
(19, 'success-stories', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-04-07 08:07:08', '2025-04-07 08:07:08'),
(20, 'business_idea', 2, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Mobile Safari/537.36', '2025-04-07 09:03:32', '2025-04-07 09:03:32'),
(21, 'success_story', 2, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Mobile Safari/537.36', '2025-04-07 09:03:58', '2025-04-07 09:03:58'),
(22, 'business-news', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-04-07 09:46:33', '2025-04-07 09:46:33'),
(23, 'blog', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-04-07 09:58:14', '2025-04-07 09:58:14'),
(24, 'interview', 12, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-04-07 10:12:27', '2025-04-07 10:12:27'),
(25, 'blog', 31, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2025-04-09 08:05:40', '2025-04-09 08:05:40'),
(26, 'success_story', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2025-04-09 08:18:03', '2025-04-09 08:18:03'),
(27, 'success-stories', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2025-04-09 08:18:10', '2025-04-09 08:18:10'),
(28, 'interview', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2025-04-09 09:42:51', '2025-04-09 09:42:51'),
(29, 'interview', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2025-04-09 10:23:28', '2025-04-09 10:23:28'),
(30, 'success_story', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2025-04-10 02:44:18', '2025-04-10 02:44:18'),
(31, 'interview', 13, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2025-04-10 07:21:01', '2025-04-10 07:21:01'),
(32, 'blog', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2025-04-10 10:23:55', '2025-04-10 10:23:55'),
(33, 'business_idea', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2025-04-10 10:33:23', '2025-04-10 10:33:23'),
(34, 'business_news', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2025-04-10 10:33:32', '2025-04-10 10:33:32'),
(35, 'resource', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2025-04-10 10:33:42', '2025-04-10 10:33:42'),
(36, 'blog', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2025-04-10 10:34:33', '2025-04-10 10:34:33'),
(37, 'book', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', '2025-04-14 11:22:36', '2025-04-14 11:22:36'),
(38, 'business_news', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', '2025-05-28 03:32:54', '2025-05-28 03:32:54'),
(39, 'blog', 29, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', '2025-05-28 03:33:32', '2025-05-28 03:33:32'),
(40, 'resource', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', '2025-05-28 03:33:56', '2025-05-28 03:33:56'),
(41, 'resource', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-11 07:46:56', '2025-06-11 07:46:56'),
(42, 'resource', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-11 07:47:19', '2025-06-11 07:47:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_us`
--
ALTER TABLE `about_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `basic_settings`
--
ALTER TABLE `basic_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `books_slug_unique` (`slug`);

--
-- Indexes for table `business_ideas`
--
ALTER TABLE `business_ideas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `business_ideas_slug_unique` (`slug`);

--
-- Indexes for table `business_news`
--
ALTER TABLE `business_news`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `business_news_slug_unique` (`slug`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_commentable_type_commentable_id_index` (`commentable_type`,`commentable_id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_certifications`
--
ALTER TABLE `course_certifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_certifications_course_id_foreign` (`course_id`);

--
-- Indexes for table `course_faqs`
--
ALTER TABLE `course_faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_key_aspects`
--
ALTER TABLE `course_key_aspects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_key_aspects_course_id_foreign` (`course_id`);

--
-- Indexes for table `course_key_concepts`
--
ALTER TABLE `course_key_concepts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_learner_stories`
--
ALTER TABLE `course_learner_stories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_learner_stories_course_id_foreign` (`course_id`);

--
-- Indexes for table `course_syllabi`
--
ALTER TABLE `course_syllabi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_syllabi_course_id_foreign` (`course_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `forum_supports`
--
ALTER TABLE `forum_supports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `interviews`
--
ALTER TABLE `interviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `interviews_slug_unique` (`slug`);

--
-- Indexes for table `interviews_page_settings`
--
ALTER TABLE `interviews_page_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `likes_likeable_type_likeable_id_index` (`likeable_type`,`likeable_id`);

--
-- Indexes for table `meta_tags`
--
ALTER TABLE `meta_tags`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mission_visions`
--
ALTER TABLE `mission_visions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `module_category_subcategory_pivot`
--
ALTER TABLE `module_category_subcategory_pivot`
  ADD PRIMARY KEY (`id`),
  ADD KEY `module_category_subcategory_pivot_module_type_module_id_index` (`module_type`,`module_id`),
  ADD KEY `module_category_subcategory_pivot_category_id_foreign` (`category_id`),
  ADD KEY `module_category_subcategory_pivot_sub_category_id_foreign` (`sub_category_id`);

--
-- Indexes for table `news_letter_subscriptions`
--
ALTER TABLE `news_letter_subscriptions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `otps`
--
ALTER TABLE `otps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `otps_user_id_foreign` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `post_tag`
--
ALTER TABLE `post_tag`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `privacy_policies`
--
ALTER TABLE `privacy_policies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `related_faqs`
--
ALTER TABLE `related_faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `related_items`
--
ALTER TABLE `related_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `related_items_parent_type_parent_id_index` (`parent_type`,`parent_id`),
  ADD KEY `related_items_related_type_related_id_index` (`related_type`,`related_id`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `resources`
--
ALTER TABLE `resources`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `resources_slug_unique` (`slug`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `success_stories`
--
ALTER TABLE `success_stories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `success_stories_slug_unique` (`slug`);

--
-- Indexes for table `taggables`
--
ALTER TABLE `taggables`
  ADD PRIMARY KEY (`id`),
  ADD KEY `taggables_module_type_module_id_index` (`module_type`,`module_id`),
  ADD KEY `taggables_tag_id_foreign` (`tag_id`),
  ADD KEY `taggables_category_id_foreign` (`category_id`),
  ADD KEY `taggables_sub_category_id_foreign` (`sub_category_id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tags_name_unique` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `views`
--
ALTER TABLE `views`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_us`
--
ALTER TABLE `about_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `basic_settings`
--
ALTER TABLE `basic_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `business_ideas`
--
ALTER TABLE `business_ideas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `business_news`
--
ALTER TABLE `business_news`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `course_certifications`
--
ALTER TABLE `course_certifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `course_faqs`
--
ALTER TABLE `course_faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `course_key_aspects`
--
ALTER TABLE `course_key_aspects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `course_key_concepts`
--
ALTER TABLE `course_key_concepts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `course_learner_stories`
--
ALTER TABLE `course_learner_stories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `course_syllabi`
--
ALTER TABLE `course_syllabi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `forum_supports`
--
ALTER TABLE `forum_supports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `interviews`
--
ALTER TABLE `interviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `interviews_page_settings`
--
ALTER TABLE `interviews_page_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meta_tags`
--
ALTER TABLE `meta_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=172;

--
-- AUTO_INCREMENT for table `mission_visions`
--
ALTER TABLE `mission_visions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `module_category_subcategory_pivot`
--
ALTER TABLE `module_category_subcategory_pivot`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `news_letter_subscriptions`
--
ALTER TABLE `news_letter_subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `otps`
--
ALTER TABLE `otps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `post_tag`
--
ALTER TABLE `post_tag`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `privacy_policies`
--
ALTER TABLE `privacy_policies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `related_faqs`
--
ALTER TABLE `related_faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `related_items`
--
ALTER TABLE `related_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `resources`
--
ALTER TABLE `resources`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `success_stories`
--
ALTER TABLE `success_stories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `taggables`
--
ALTER TABLE `taggables`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `views`
--
ALTER TABLE `views`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `course_certifications`
--
ALTER TABLE `course_certifications`
  ADD CONSTRAINT `course_certifications_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_key_aspects`
--
ALTER TABLE `course_key_aspects`
  ADD CONSTRAINT `course_key_aspects_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_learner_stories`
--
ALTER TABLE `course_learner_stories`
  ADD CONSTRAINT `course_learner_stories_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_syllabi`
--
ALTER TABLE `course_syllabi`
  ADD CONSTRAINT `course_syllabi_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `module_category_subcategory_pivot`
--
ALTER TABLE `module_category_subcategory_pivot`
  ADD CONSTRAINT `module_category_subcategory_pivot_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `module_category_subcategory_pivot_sub_category_id_foreign` FOREIGN KEY (`sub_category_id`) REFERENCES `sub_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `otps`
--
ALTER TABLE `otps`
  ADD CONSTRAINT `otps_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `taggables`
--
ALTER TABLE `taggables`
  ADD CONSTRAINT `taggables_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `taggables_sub_category_id_foreign` FOREIGN KEY (`sub_category_id`) REFERENCES `sub_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `taggables_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
