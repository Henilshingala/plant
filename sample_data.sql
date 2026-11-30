USE plant_shop;
/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.20-13.1.2-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: plant_shop
-- ------------------------------------------------------
-- Server version	13.1.2-MariaDB

SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT;
SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS;
SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION;
SET NAMES utf8mb4;
SET @OLD_TIME_ZONE=@@TIME_ZONE;
SET TIME_ZONE='+00:00';
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Dumping data for table `categories`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `categories` WRITE;
ALTER TABLE `categories` DISABLE KEYS;
INSERT INTO `categories` VALUES
(1,'Indoor Plants','Beautiful plants that thrive indoors',NULL,'2026-11-30 15:40:06','indoor-plants.jpg'),
(2,'Outdoor Plants','Perfect plants for your garden',NULL,'2026-11-30 15:40:06','outdoor-plants.jpg'),
(3,'Succulents','Low-maintenance desert plants',NULL,'2026-11-30 15:40:06','succulents.jpg'),
(4,'Flowering Plants','Colorful plants that bloom',NULL,'2026-11-30 15:40:06','flowering-plants.jpg'),
(5,'Cacti','Spiny desert cacti for sunny spots',NULL,'2026-11-30 15:40:06','cacti.jpg'),
(6,'Herbs','Aromatic culinary and medicinal herbs',NULL,'2026-11-30 15:40:06','herbs.jpg'),
(7,'Bonsai','Miniature cultivated trees shaped by hand',NULL,'2026-11-30 15:40:06','bonsai.jpg');
ALTER TABLE `categories` ENABLE KEYS;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Dumping data for table `products`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `products` WRITE;
ALTER TABLE `products` DISABLE KEYS;
INSERT INTO `products` VALUES
(1,1,'Snake Plant','Snake Plant - Sansevieria; very hardy, tolerates low light and infrequent watering; excellent air-purifier.',25.98,27,'photo-snake-plant.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-snake-plant.jpg'),
(2,1,'Peace Lily','Peace Lily - Spathiphyllum; elegant white blooms; thrives in shade; signals thirst by drooping.',28.48,30,'photo-peace-lily.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-peace-lily.jpg'),
(3,1,'Spider Plant','Spider Plant - Chlorophytum comosum; pet-safe, easy-care; produces baby plantlets (spiderettes).',30.98,33,'photo-spider-plant.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-spider-plant.jpg'),
(4,1,'ZZ Plant','ZZ Plant - Zamioculcas zamiifolia; glossy dark leaves; extremely low-maintenance, drought tolerant.',33.48,36,'photo-zz-plant.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-zz-plant.jpg'),
(5,1,'Pothos','Pothos - Epipremnum aureum; trailing vine; nearly indestructible; many variegations.',35.98,39,'photo-pothos.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-pothos.jpg'),
(6,1,'Rubber Plant','Rubber Plant - Ficus elastica; large glossy leaves; bold architectural indoor tree.',38.48,42,'photo-rubber-plant.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-rubber-plant.jpg'),
(7,1,'Monstera','Monstera - Monstera deliciosa; signature split leaves; climbs a moss pole; bright indirect light.',40.98,45,'photo-monstera.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-monstera.jpg'),
(8,1,'Fiddle Leaf Fig','Fiddle Leaf Fig - Ficus lyrata; large violin-shaped leaves; striking modern statement plant.',43.48,48,'photo-fiddle-leaf-fig.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-fiddle-leaf-fig.jpg'),
(9,1,'Philodendron','Philodendron - Philodendron hederaceum; heart-shaped trailing leaves; adaptable and resilient.',45.98,51,'photo-philodendron.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-philodendron.jpg'),
(10,1,'Dracaena','Dracaena - Dracaena spp.; sword-like foliage; improves indoor air; very easy care.',48.48,54,'photo-dracaena.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-dracaena.jpg'),
(11,2,'Rose Bush','Rose Bush - Rosa; classic fragrant blooms; sun-loving; prune in dormancy.',35.98,34,'photo-rose-bush.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-rose-bush.jpg'),
(12,2,'Lavender','Lavender - Lavandula; aromatic purple spikes; drought tolerant; attracts pollinators.',38.48,37,'photo-lavender.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-lavender.jpg'),
(13,2,'Japanese Maple','Japanese Maple - Acer palmatum; delicate foliage; stunning autumn colour; part shade.',40.98,40,'photo-japanese-maple.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-japanese-maple.jpg'),
(14,2,'Hosta','Hosta - Hosta spp.; shade-tolerant foliage; lush clumps; great groundcover.',43.48,43,'photo-hosta.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-hosta.jpg'),
(15,2,'Daylily','Daylily - Hemerocallis; trumpet blooms; tough perennial; reblooming varieties.',45.98,46,'photo-daylily.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-daylily.jpg'),
(16,2,'Boxwood','Boxwood - Buxus; dense evergreen; ideal hedging; slow-growing.',48.48,49,'photo-boxwood.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-boxwood.jpg'),
(17,2,'Hydrangea','Hydrangea - Hydrangea; large mophead/lattice blooms; colour shifts with soil pH.',50.98,52,'photo-hydrangea.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-hydrangea.jpg'),
(18,2,'Coneflower','Coneflower - Echinacea; purple daisy-like flowers; drought tolerant; attracts butterflies.',53.48,55,'photo-coneflower.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-coneflower.jpg'),
(19,2,'Ornamental Grass','Ornamental Grass - Carex/Miscanthus; architectural foliage; sways in breeze; low maintenance.',55.98,58,'photo-ornamental-grass.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-ornamental-grass.jpg'),
(20,2,'Evergreen Shrub','Evergreen Shrub - Broadleaf evergreen; year-round structure; privacy and shelter.',58.48,61,'photo-evergreen-shrub.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-evergreen-shrub.jpg'),
(21,3,'Aloe Vera','Aloe Vera - Aloe; medicinal gel; drought tolerant; bright light; easy propagation.',15.98,26,'photo-aloe-vera.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-aloe-vera.jpg'),
(22,3,'Jade Plant','Jade Plant - Crassula ovata; thick glossy leaves; long-lived; symbol of prosperity.',18.48,29,'photo-jade-plant.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-jade-plant.jpg'),
(23,3,'Echeveria','Echeveria - Echeveria; rosette form; pastel varieties; bright light; water deeply then dry.',20.98,32,'photo-echeveria.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-echeveria.jpg'),
(24,3,'Sedum','Sedum - Sedum; stonecrop; hardy groundcover; fleshy leaves; drought tolerant.',23.48,35,'photo-sedum.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-sedum.jpg'),
(25,3,'Haworthia','Haworthia - Haworthia; small rosettes; tolerates lower light; haworthia retusa varieties.',25.98,38,'photo-haworthia.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-haworthia.jpg'),
(26,3,'Kalanchoe','Kalanchoe - Kalanchoe; flowering succulent; bell-shaped blooms; easy indoor care.',28.48,41,'photo-kalanchoe.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-kalanchoe.jpg'),
(27,3,'Crassula','Crassula - Crassula spp.; stacked foliage; low-water; compact forms.',30.98,44,'photo-crassula.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-crassula.jpg'),
(28,3,'Sempervivum','Sempervivum - Sempervivum; hen-and-chicks; cold hardy; forms mats of rosettes.',33.48,47,'photo-sempervivum.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-sempervivum.jpg'),
(29,3,'Agave','Agave - Agave; dramatic rosette; drought tolerant; architectural accent.',35.98,50,'photo-agave.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-agave.jpg'),
(30,3,'String of Pearls','String of Pearls - Senecio rowleyanus; trailing pearl-like beads; bright light; let soil dry.',38.48,53,'photo-string-of-pearls.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-string-of-pearls.jpg'),
(31,4,'Orchid','Orchid - Phalaenopsis; elegant long-lasting blooms; epiphytic; high humidity.',23.98,33,'photo-orchid.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-orchid.jpg'),
(32,4,'Gerbera Daisy','Gerbera Daisy - Gerbera jamesonii; vivid daisy-like flowers; cheerful; sun to part shade.',26.48,36,'photo-gerbera-daisy.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-gerbera-daisy.jpg'),
(33,4,'African Violet','African Violet - Saintpaulia; compact; purple/pink/white blooms; bright indirect light.',28.98,39,'photo-african-violet.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-african-violet.jpg'),
(34,4,'Marigold','Marigold - Tagetes; cheerful orange/yellow; pest-deterrent; sun-loving annual.',31.48,42,'photo-marigold.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-marigold.jpg'),
(35,4,'Petunia','Petunia - Petunia; trailing or upright; trumpet blooms; hanging baskets; full sun.',33.98,45,'photo-petunia.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-petunia.jpg'),
(36,4,'Chrysanthemum','Chrysanthemum - Chrysanthemum; autumn daisies; many colours; cool-season bloomer.',36.48,48,'photo-chrysanthemum.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-chrysanthemum.jpg'),
(37,4,'Carnation','Carnation - Dianthus caryophyllus; frilled petals; fragrant; cut-flower favourite.',38.98,51,'photo-carnation.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-carnation.jpg'),
(38,4,'Begonia','Begonia - Begonia; waxy/angel-wing foliage; shade tolerant; colourful blooms.',41.48,54,'photo-begonia.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-begonia.jpg'),
(39,4,'Impatiens','Impatiens - Impatiens; shade-loving; continuous flowers; great for borders.',43.98,57,'photo-impatiens.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-impatiens.jpg'),
(40,4,'Pansy','Pansy - Viola; face-like bi-colour flowers; cool-weather; edible petals.',46.48,60,'photo-pansy.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-pansy.jpg'),
(41,5,'Barrel Cactus','Barrel Cactus - Ferocactus; spherical ribbed body; full sun; drought tolerant.',20.98,25,'photo-barrel-cactus.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-barrel-cactus.jpg'),
(42,5,'Prickly Pear','Prickly Pear - Opuntia; flat paddle pads; edible fruit (tuna); sun; well-draining.',23.48,28,'photo-prickly-pear.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-prickly-pear.jpg'),
(43,5,'Christmas Cactus','Christmas Cactus - Schlumbergera; jointed stems; winter blooms; epiphytic; bright indirect.',25.98,31,'photo-christmas-cactus.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-christmas-cactus.jpg'),
(44,5,'Golden Barrel','Golden Barrel - Echinocactus grusonii; golden spines; sun; very slow growing.',28.48,34,'photo-golden-barrel.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-golden-barrel.jpg'),
(45,5,'Fishhook Cactus','Fishhook Cactus - Ferocactus wislizeni; hooked spines; barrel form; drought tolerant.',30.98,37,'photo-fishhook-cactus.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-fishhook-cactus.jpg'),
(46,5,'Pincushion Cactus','Pincushion Cactus - Mammillaria; dense pincushion spines; small clustering; full sun.',33.48,40,'photo-pincushion-cactus.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-pincushion-cactus.jpg'),
(47,5,'Bunny Ear Cactus','Bunny Ear Cactus - Opuntia microdasys; padded rabbit-ear pads; golden glochids; sun.',35.98,43,'photo-bunny-ear-cactus.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-bunny-ear-cactus.jpg'),
(48,5,'Old Man Cactus','Old Man Cactus - Cephalocereus senilis; long white hairs; sculptural; full sun.',38.48,46,'photo-old-man-cactus.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-old-man-cactus.jpg'),
(49,5,'Moon Cactus','Moon Cactus - Gymnocalycium mihanovichii; bright neon top grafted; easy houseplant.',40.98,49,'photo-moon-cactus.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-moon-cactus.jpg'),
(50,5,'Torch Cactus','Torch Cactus - Echinopsis; columnar; dramatic nocturnal blooms; full sun.',43.48,52,'photo-torch-cactus.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-torch-cactus.jpg'),
(51,6,'Basil','Basil - Ocimum basilicum; sweet aromatic leaves; great for pesto; sun; pinch to bush.',10.98,32,'photo-basil.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-basil.jpg'),
(52,6,'Mint','Mint - Mentha; vigorous spreading; tea & garnish; contain it; part shade.',13.48,35,'photo-mint.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-mint.jpg'),
(53,6,'Rosemary','Rosemary - Salvia rosmarinus; needle aromatic; drought tolerant; full sun.',15.98,38,'photo-rosemary.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-rosemary.jpg'),
(54,6,'Thyme','Thyme - Thymus; tiny aromatic leaves; culinary & medicinal; drought tolerant.',18.48,41,'photo-thyme.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-thyme.jpg'),
(55,6,'Parsley','Parsley - Petroselinum; flat or curly; rich vitamins; biennial; bright light.',20.98,44,'photo-parsley.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-parsley.jpg'),
(56,6,'Cilantro','Cilantro - Coriandrum sativum; fresh cilantro leaves + coriander seed; cool-season.',23.48,47,'photo-cilantro.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-cilantro.jpg'),
(57,6,'Oregano','Oregano - Origanum vulgare; robust aromatic; Mediterranean; full sun; dry soil.',25.98,50,'photo-oregano.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-oregano.jpg'),
(58,6,'Sage','Sage - Salvia officinalis; silvery aromatic; medicinal; drought tolerant; full sun.',28.48,53,'photo-sage.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-sage.jpg'),
(59,6,'Chives','Chives - Allium schoenoprasum; mild onion flavour; perennial; edible purple flowers.',30.98,56,'photo-chives.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-chives.jpg'),
(60,6,'Lemon Balm','Lemon Balm - Melissa officinalis; lemon scent; calming tea; spreads; part shade.',33.48,59,'photo-lemon-balm.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-lemon-balm.jpg'),
(61,7,'Juniper Bonsai','Juniper Bonsai - Juniperus; evergreen needle; classic formal styles; bright; low water.',50.98,24,'photo-juniper-bonsai.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-juniper-bonsai.jpg'),
(62,7,'Ficus Bonsai','Ficus Bonsai - Ficus retusa/microcarpa; glossy leaves; indoor; aerial roots; adaptable.',53.48,27,'photo-ficus-bonsai.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-ficus-bonsai.jpg'),
(63,7,'Jade Bonsai','Jade Bonsai - Crassula ovata; succulent; thick trunk; bonsai-styled; bright light.',55.98,30,'photo-jade-bonsai.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-jade-bonsai.jpg'),
(64,7,'Maple Bonsai','Maple Bonsai - Acer palmatum; stunning autumn colour; deciduous; delicate.',58.48,33,'photo-maple-bonsai.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-maple-bonsai.jpg'),
(65,7,'Pine Bonsai','Pine Bonsai - Pinus; rugged bark; needle; outdoor; refined silhouette.',60.98,36,'photo-pine-bonsai.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-pine-bonsai.jpg'),
(66,7,'Elm Bonsai','Elm Bonsai - Ulmus; vase shape; deciduous; classic styles; patient shaping.',63.48,39,'photo-elm-bonsai.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-elm-bonsai.jpg'),
(67,7,'Cedar Bonsai','Cedar Bonsai - Cedrus; aromatic; scale foliage; conifer; outdoor hardy.',65.98,42,'photo-cedar-bonsai.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-cedar-bonsai.jpg'),
(68,7,'Bougainvillea Bonsai','Bougainvillea Bonsai - Bougainvillea; vivid bracts; thorny; sun; drought tolerant.',68.48,45,'photo-bougainvillea-bonsai.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-bougainvillea-bonsai.jpg'),
(69,7,'Azalea Bonsai','Azalea Bonsai - Rhododendron; seasonal colourful blooms; acidic soil; bright.',70.98,48,'photo-azalea-bonsai.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-azalea-bonsai.jpg'),
(70,7,'Ginkgo Bonsai','Ginkgo Bonsai - Ginkgo biloba; fan-shaped leaves; golden autumn; hardy; adaptable.',73.48,51,'photo-ginkgo-bonsai.jpg','2026-11-30 15:40:06','2026-11-30 15:44:11','photo-ginkgo-bonsai.jpg');
ALTER TABLE `products` ENABLE KEYS;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
SET TIME_ZONE=@OLD_TIME_ZONE;

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT;
SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS;
SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-11-30 21:14:16

