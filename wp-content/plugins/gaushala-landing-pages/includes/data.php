<?php


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'gaushala_lp_get_data' ) ) {
	function gaushala_lp_get_data( $img_base_url = '' ) {
		$img = trailingslashit( $img_base_url );

		return array(
			'meta'         => array(
				'title'       => 'Donate for Gaushala — Goshala Donation for Cow Care!',
				'description' => 'Support cow welfare with your Gaushala donation. Donate online for cow shelter, goshala construction, and cow care at Gupt Vrindavan Dham. Your donation for gaushala protects hundreds of desi cows.',
				'notice'      => 'Serve Gau Mata and offer your seva at Gupt Vrindavan Dham. Your support helps provide care and protection to the cows.',
				'whatsapp'    => '919660071666',
				'whatsapp_url'=> 'https://wa.me/919660071666',
				'email'       => 'dmt@hkmjaipur.org',
				'login_url'   => 'https://donation.guptvrindavandham.org/account/login/',
				'account_url' => 'https://donation.guptvrindavandham.org/account/',
				'terms_url'   => 'https://guptvrindavandham.org/terms-and-conditions/',
				'privacy_url' => 'https://guptvrindavandham.org/privacy-policy/',
				'home_url'    => 'https://donation.guptvrindavandham.org/',
				'youtube_url' => 'https://www.youtube.com/embed/bSRw7HBd7-M?autoplay=1&mute=1&loop=1&playlist=bSRw7HBd7-M&rel=0&showinfo=0',
				'socials'     => array(
					'youtube'   => 'https://www.youtube.com/@guptvrindavandham',
					'instagram' => 'https://www.instagram.com/guptvrindavandham/',
					'twitter'   => 'https://twitter.com/guptvrindavan',
					'facebook'  => 'https://www.facebook.com/guptvrindavandham/',
				),
			),
			'images'       => array(
				'logo'               => $img . 'ui/logo.png',
				'hero_banner'        => $img . 'ui/hero-banner.webp',
				'hero_banner_mobile' => $img . 'ui/hero-banner-mobile.webp',
				'prop_1'             => $img . 'ui/prop-1.svg',
				'prop_2'             => $img . 'ui/prop-2.svg',
				'upi_qr'             => $img . 'ui/upi-qr.webp',
				'supported_payments' => $img . 'ui/supported-payments.png',
				'chat_icon'          => $img . 'ui/chat-icon.svg',
				'blessings'          => array(
					array(
						'src' => $img . 'blessings/80g-tax.webp',
						'alt' => 'Donate and avail 80 G Tax exemption benefits',
					),
					array(
						'src' => $img . 'blessings/certificate.webp',
						'alt' => 'Receive donation certificate & receipt in your name',
					),
				),
				'gallery'            => array(
					$img . 'gallery/174.jpg',
					$img . 'gallery/175.jpg',
					$img . 'gallery/176.jpg',
					$img . 'gallery/177.jpg',
					$img . 'gallery/178.jpg',
					$img . 'gallery/179.jpg',
				),
			),
			'stats'        => array(
				'heading'  => 'A Mission of Love and Healing',
				'subtitle' => 'Providing Care and Hope to Cows & Bulls—Together, We Can Make a Difference!',
				'items'    => array(
					array(
						'value' => '20,000',
						'label' => 'Serving with Love & Care!',
					),
					array(
						'value' => '1,500',
						'label' => 'Under Treatment: Fighting for Life!',
					),
					array(
						'value' => '13,000',
						'label' => 'Healed & Given a New Chance!',
					),
				),
			),
			'fundraiser'   => array(
				'raised'     => 2458626,
				'goal'       => 10332530,
				'raised_fmt' => '₹ 2,458,626',
				'goal_fmt'   => '₹ 10,332,530',
				'heading'    => 'Where your money will be spent?',
				'rows'       => array(
					array( 'material' => 'Shed Construction Material', 'qty' => '2,000', 'price' => '650', 'total' => '₹ 1,300,000' ),
					array( 'material' => 'Medical Kit', 'qty' => '2,971', 'price' => '640', 'total' => '₹ 1,901,440' ),
					array( 'material' => 'Green Fodder Bundle (100Kg)', 'qty' => '2,971', 'price' => '500', 'total' => '₹ 1,485,500' ),
					array( 'material' => 'Jaggery', 'qty' => '1,981', 'price' => '600', 'total' => '₹ 1,188,600' ),
					array( 'material' => 'Animal Calcium (10L)', 'qty' => '2,476', 'price' => '500', 'total' => '₹ 1,238,000' ),
					array( 'material' => 'Dry Fodder Bundle (45Kg)', 'qty' => '2,476', 'price' => '540', 'total' => '₹ 1,337,040' ),
					array( 'material' => 'Daliya', 'qty' => '1,981', 'price' => '550', 'total' => '₹ 1,089,550' ),
					array( 'material' => 'Sugar Cane Bundle', 'qty' => '1,981', 'price' => '400', 'total' => '₹ 792,400' ),
				),
			),
			'serve'        => array(
				'heading' => 'Serve Gau Mata at Gupt Vrindavan Dham Gaushala',
				'intro'   => array(
					'<strong>The Skanda Purana says: The holy month of Kartik grants the punya of visiting all sacred places and bathing in all holy rivers.</strong> In this most auspicious month of the year, attract the special blessings of Lord Krishna by serving his beloved Gau Mata. Cows are very dear to Lord Krishna, yet thousands of cows are suffering helplessly on the streets.',
					'Currently, we serve <strong>17000+ Abandoned &amp; Injured</strong> cows daily in our Gaushala.',
					'Even your small contribution helps us to provide nutritious fodder, clean water, medical treatment and safe shelter to save these cows and give them the loving home they deserve.',
				),
				'more'    => array(
					'As a Government-Approved Gaushala, we receive around 30–40 Gau Mata every day, many of whom arrive in urgent need of medical treatment and care. They need nutritious fodder, medicines, shelter, and daily care from the moment they arrive. This is not possible without your support.',
					'Come forward and give them a new life. Every contribution makes a difference.',
				),
			),
			'seva_items'   => array(
				array( 'id' => 'cow-shed-seva', 'title' => 'Cow Shed Seva', 'amount' => 2100, 'amount_fmt' => '₹2,100', 'img' => $img . 'seva/cow-shed-seva.webp', 'tag' => 'Shelter' ),
				array( 'id' => 'green-fodder-seva', 'title' => 'Green Fodder Seva (100 KG)', 'amount' => 501, 'amount_fmt' => '₹501', 'img' => $img . 'seva/green-fodder-seva.webp', 'tag' => 'Daily Feed' ),
				array( 'id' => 'first-roti', 'title' => 'First Roti for cow', 'amount' => 101, 'amount_fmt' => '₹101', 'img' => $img . 'seva/first-roti.png', 'tag' => 'Popular' ),
				array( 'id' => 'nandi-seva', 'title' => 'Nandi Seva', 'amount' => 251, 'amount_fmt' => '₹251', 'img' => $img . 'seva/nandi-seva.jpg', 'tag' => 'Nandi Care' ),
				array( 'id' => 'feed-20-cows', 'title' => 'Feed 20 Cows', 'amount' => 1100, 'amount_fmt' => '₹1,100', 'img' => $img . 'seva/feed-20-cows.jpg', 'tag' => 'Nourishment' ),
				array( 'id' => 'medicines-kit', 'title' => 'Medicines Kit for Cows', 'amount' => 1100, 'amount_fmt' => '₹1,100', 'img' => $img . 'seva/medicines-kit.webp', 'tag' => 'Medical' ),
				array( 'id' => 'cow-treatment-seva', 'title' => 'Cow Treatment Seva', 'amount' => 1100, 'amount_fmt' => '₹1,100', 'img' => $img . 'seva/cow-treatment-seva.webp', 'tag' => 'Emergency' ),
				array( 'id' => 'adopt-calf', 'title' => 'Adopt Calf for 1 Month', 'amount' => 2100, 'amount_fmt' => '₹2,100', 'img' => $img . 'seva/adopt-calf.png', 'tag' => 'Adoption' ),
				array( 'id' => 'adopt-cow', 'title' => 'Adopt Cow for 1 Month', 'amount' => 2100, 'amount_fmt' => '₹2,100', 'img' => $img . 'seva/adopt-cow.jpg', 'tag' => 'Adoption' ),
			),
			'blessings'    => array(
				'heading' => 'Blessings for Our Donors',
				'intro'   => 'Every act of Seva carries blessings. As a token of gratitude, we share sacred offerings with our donors.',
				'items'   => array(
					'1. Maha Prasadam Box (on contribution of ₹ 1800 or above)',
					'2. Narasimha Kavach Sutra (Home Delivery)',
					'3. Under section 80G your contributions are eligible for tax benefits',
					'4. Narasimha Yagna Tilak',
					'5. Donation Certificate',
				),
			),
			'contributors' => array(
				array( 'name' => 'Soumya Ranjan Senapati', 'amount' => '₹ 501', 'time' => 'about 3 hours ago' ),
				array( 'name' => 'Meenakshi', 'amount' => '₹ 510', 'time' => 'about 3 hours ago' ),
				array( 'name' => 'Abhishek Haridasan', 'amount' => '₹ 870', 'time' => 'about 3 hours ago' ),
				array( 'name' => 'SHANTI DEVI', 'amount' => '₹ 50', 'time' => 'about 2 hours ago' ),
				array( 'name' => 'Shashi Shekaran Karunakaran', 'amount' => '₹ 103', 'time' => 'about 2 hours ago' ),
				array( 'name' => 'Hitesh', 'amount' => '₹ 103', 'time' => 'about 4 hours ago' ),
				array( 'name' => 'Hiren Dhingreja', 'amount' => '₹ 1122', 'time' => 'about 5 hours ago' ),
				array( 'name' => 'Raj Chauhan', 'amount' => '₹ 103', 'time' => 'about 5 hours ago' ),
				array( 'name' => 'Dev Prajapati', 'amount' => '₹ 306', 'time' => 'about 5 hours ago' ),
				array( 'name' => 'ISHU GOYAL', 'amount' => '₹ 11', 'time' => 'about 6 hours ago' ),
				array( 'name' => 'SANJU SHARMA', 'amount' => '₹ 151', 'time' => 'about 6 hours ago' ),
				array( 'name' => 'VIJAY AGRAWAL', 'amount' => '₹ 101', 'time' => 'about 6 hours ago' ),
				array( 'name' => 'POONAM PRADNANI', 'amount' => '₹ 51', 'time' => 'about 6 hours ago' ),
				array( 'name' => 'Simran Agarwal', 'amount' => '₹ 11', 'time' => 'about 6 hours ago' ),
			),
			'bank'         => array(
				'upi_id'       => 'goseva.augp@aubank',
				'account_name' => 'Hare Krishna Movement Jaipur',
				'account_no'   => '677501700696',
				'bank_name'    => 'ICICI Bank',
				'ifsc'         => 'ICIC0007299',
				'tax_ref'      => 'AAATH7322QF20218',
			),
			'daily_care'   => array(
				'heading'  => 'Daily Cow Care At Our Gaushala',
				'quote'    => '“सेवा वही सच्ची है जो प्रतिदिन, प्रेम से की जाए।”',
				'subtitle' => 'From feeding nutritious fodder to providing emergency medical treatments, every cow at Gupt Vrindavan Dham Gaushala receives this seva each day. Your donation keeps this seva alive.',
				'cards'    => array(
					array(
						'title' => 'Cow Care',
						'desc'  => 'Offering dedicated care and protection to cows, ensuring their health and well-being through seva.',
						'img'   => $img . 'care/cow-care.webp',
					),
					array(
						'title' => 'Cow Treatment',
						'desc'  => 'Support cow treatment initiatives to provide essential medical care and improve the health of cows.',
						'img'   => $img . 'care/cow-treatment.webp',
					),
					array(
						'title' => 'Cow Protection Services',
						'desc'  => 'Join our cow protection services to safeguard cows from harm and promote their well-being.',
						'img'   => $img . 'care/cow-protection.webp',
					),
					array(
						'title' => 'Green Fodder',
						'desc'  => 'Donate to support the growth of green fodder, providing nutritious feed for healthy cows.',
						'img'   => $img . 'care/green-fodder.webp',
					),
					array(
						'title' => 'Nourish Cows',
						'desc'  => 'Help provide essential care for cows, ensuring their safety, health, and happiness through your donations.',
						'img'   => $img . 'care/nourish-cows.webp',
					),
				),
			),
			'testimonials' => array(
				array(
					'name'  => 'Manoj Muntashir Shukla',
					'role'  => 'Popular Poet & Lyricist',
					'quote' => '“इस पुण्य प्रयास के माध्यम से प्रतिदिन हज़ारों गायों की सेवा और ज़रूरतमंदों को निःशुल्क प्रसाद वितरण किया जा रहा है। हमें भी इस ऐतिहासिक यज्ञ में सहभागी बनकर अपना योगदान देना चाहिए।”',
					'img'   => $img . 'testimonials/manoj.png',
				),
				array(
					'name'  => 'Princess Diya Kumari',
					'role'  => 'Hon’ble Deputy Chief Minister of Rajasthan',
					'quote' => '“यह गौ पुनर्वास केंद्र करुणा, संस्कृति और नवाचार का अद्वितीय संगम है, जहाँ सेवा और समर्पण का अद्भुत उदाहरण देखने को मिलता है।”',
					'img'   => $img . 'testimonials/diya-kumari.png',
				),
				array(
					'name'  => 'Shri Bhajanlal Sharma Ji',
					'role'  => 'Hon’ble Chief Minister of Rajasthan',
					'quote' => '“This cow rehabilitation centre is doing exceptional work, offering a safe and loving home to over 20,000 cows in need.”',
					'img'   => $img . 'testimonials/bhajanlal.png',
				),
				array(
					'name'  => 'Ramcharan Bohra',
					'role'  => 'Former Member of Parliament, Jaipur',
					'quote' => 'इस गौ पुनर्वास केंद्र में सनातन धर्म को बढ़ावा देने के लिए अद्भुत प्रयास किये जा रहे हैं, विशेष रूप से गौशाला के माध्यम से बेहसहारा, लाचार एवं निराश्रित गौ वंश की सेवा करके। सभी भक्तों का बहुत बहुत धन्यवाद!',
					'img'   => $img . 'testimonials/ramcharan.jpg',
				),
				array(
					'name'  => 'Shri Narendra Modi',
					'role'  => 'Hon’ble Prime Minister of India',
					'quote' => 'Gau Seva is not just a tradition—it’s a responsibility towards our culture, environment, and rural economy. I commend every sincere effort dedicated to cow protection and urge all citizens to support such noble initiatives.',
					'img'   => $img . 'testimonials/narendra-modi.jpeg',
				),
				array(
					'name'  => 'Shri Jagdish Chandra Sharma',
					'role'  => 'IPS, DIG, CID',
					'quote' => 'गौसेवा एक अत्यंत पुण्य कार्य है। इससे न केवल हमारी संस्कृति सशक्त होती है, बल्कि समाज में करुणा और सेवा की भावना भी जागृत होती है। और इस पुण्य कार्य को यह गौ पुनर्वास केंद्र बखूबी निभा रहा है। यह प्रयास वास्तव में सराहनीय है — सभी को इस नेक कार्य का हिस्सा बनना चाहिए।',
					'img'   => $img . 'testimonials/jagdish.jpeg',
				),
				array(
					'name'  => 'Kailash Kher',
					'role'  => 'Famous Singer & Composer',
					'quote' => '“गौ सेवा हमें पुण्य अर्जित करने और जीवन में पुरुषार्थ करने का एक दिव्य अवसर प्रदान करती है। सभी को इस पवित्र सेवा में अवश्य सहभागी होना चाहिए।”',
					'img'   => $img . 'testimonials/kailash-kher.png',
				),
				array(
					'name'  => 'Col. Rajeev Bharwan',
					'role'  => 'Retired Officer, Indian Army (Gorkha Regiment)',
					'quote' => '“Very beautifully, this cow rehabilitation centre is caring for 18,000 to 19,000 cows. It’s truly heartening to witness such dedicated service.”',
					'img'   => $img . 'testimonials/rajeev.png',
				),
				array(
					'name'  => 'Shri Jawahar Singh Bedham',
					'role'  => 'Minister of State, Home & Cow Husbandry Department',
					'quote' => '“This Gau Punarvas Kendra is a shining example of how tradition and innovation can come together in the service of Gau Mata.”',
					'img'   => $img . 'testimonials/jawahar.png',
				),
			),
			'faqs'         => array(
				array(
					'q' => 'When will i receive Maha Prasadam?',
					'a' => 'You will receive Maha Prasadam within one month of your donation amount of ₹1800/- or more.',
				),
				array(
					'q' => 'Is my donation eligible for tax exemption?',
					'a' => 'Yes, donations are eligible for tax exemption under Section 80G of the Income Tax Act. Once you donate, you will receive seva receipt and exemption certificate via email.',
				),
				array(
					'q' => "Can I donate in someone else's name?",
					'a' => 'Yes, you can make a donation in honor, memory, or celebration of someone else. Simply enter their name and details in the “Donor Name” section while donating.',
				),
				array(
					'q' => 'Can I visit the Gaushala?',
					'a' => 'Yes! Visitors are always welcome. You can interact with the cows, offer grass, and even perform Gau Puja. Please contact us in advance to schedule your visit.',
				),
				array(
					'q' => 'How is my donation used?',
					'a' => 'Every donation goes directly toward cow rescue, medical treatment, daily feeding, shelter maintenance, and staff who care for over 20,000 cows daily. We ensure complete transparency and responsible use of every rupee.',
				),
				array(
					'q' => 'How can i donate?',
					'a' => 'You can easily donate online via our secure website donation.guptvrindavandham.org/gau-seva. We accept UPI, debit/credit cards, net banking, and bank transfers. All details are mentioned on the donation page.',
				),
				array(
					'q' => 'What is the cost to feed or treat one cow for a day?',
					'a' => 'Feeding and caring for one cow for a day typically costs ₹70 to ₹100. You can sponsor multiple cows or select monthly seva options on our website.',
				),
			),
			'seo_section'  => array(
				'heading'    => 'Gaushala Donation Seva',
				'subheading' => 'Gau Mata Ki Seva Mein Apna Hath Badhayein',
				'intro'      => 'Gau Mata is not just an animal; she is the purest being, with motherly compassion for everyone. Yet today, she faces several challenges in living a happy and healthy life. Thousands of them are abandoned, injured, and suffering on the streets in search of food and shelter.',
				'shloka'     => '"नमो ब्रह्मण्य-देवाय गो-ब्राह्मण-हिताय च।<br>जगद्-धिताय कृष्णाय गोविन्दाय नमो नमः॥" - <strong>Srimad Bhagvatam</strong>',
				'tagline'    => 'Jo Govinda ko priya hai - woh hai Gau Mata ki seva',
				'body_1'     => 'However, it’s not just a social issue, but it\'s a spiritual emergency that needs urgent attention. Urbanization, mechanized farming and weakening of spiritual values have led to this and because of this, most of the Gaushalas like ours are overwhelmed and running critically low on resources.',
				'list_title' => 'What Our Rescued Cows Face Every Day:',
				'list_items' => array(
					'Road accidents leave cows critically injured - needing immediate care at our Gaushala',
					'Starvation, dehydration and abandonment on city roads',
					'No cow shelter or shed protection from Rajasthan’s extreme heat and monsoon floods.',
					'Orphaned calves needing 24/7 care inside our gaushala shelter units',
				),
				'body_2'     => '<strong>Your Goshala donation</strong> is not just an act of charity but a revered connection with Lord Govinda. Every single donation for goshala received directly goes towards the emergency cow care, cow shed repairing and daily feeding at our Sri Sri Krishna Balaram Gaushala, Jaipur.',
				'body_3'     => 'Help 20,000+ cows have healthy meals, clean water, and good shelter as Upvaas aapko Bhagwan ke kareeb laata hai. Gau Seva aapko Govinda ka priya banaata hai.',
				'prabhupada' => '“Protection of cows is the single-most important principle towards saving the whole world from moral and spiritual degradation.” - Srila Prabhupada - Srimad Bhagavatam 4.21.38, purport',
				'body_4'     => 'This is not just a donation for the gaushala, this is dharma in action.',
				'body_5'     => 'By supporting and donating online to Gaushala right now, which urgently needs nutritious food, daily cow care, and safe, peaceful shelter resources, Lord Govinda’s blessings will fill your home, your family, and your life with health, prosperity, and eternal good fortune, just in the same way you have protected his cows.',
				'closing'    => 'Hare Krishna!',
			),
		);
	}
}
