<?php

/**
 * Functions
 */

require_once get_template_directory() . '/inc/faq-data.php';
require_once get_template_directory() . '/inc/structured-data.php';

/**
 * WordPress標準機能
 *
 * @codex https://wpdocs.osdn.jp/%E9%96%A2%E6%95%B0%E3%83%AA%E3%83%95%E3%82%A1%E3%83%AC%E3%83%B3%E3%82%B9/add_theme_support
 */
function my_setup()
{
	add_theme_support('post-thumbnails'); /* アイキャッチ */
	add_theme_support('automatic-feed-links'); /* RSSフィード */
	add_theme_support(
		'html5',
		array( /* HTML5のタグで出力 */
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		)
	);
}
add_action('after_setup_theme', 'my_setup');

/**
 * 仕事・会社の子ページは親スラッグ付きのテーマテンプレートも検索する。
 */
function zm_add_nested_page_templates($templates)
{
  $page_uri = get_page_uri(get_queried_object_id());
  if (!$page_uri) {
    return $templates;
  }

  $slugs = explode('/', $page_uri);
  if (count($slugs) !== 2 || !in_array($slugs[0], ['work', 'company'], true)) {
    return $templates;
  }

  // WordPressの既存候補を優先し、汎用のpage.phpより前に追加する。
  array_splice($templates, -1, 0, 'page-' . implode('-', $slugs) . '.php');
  return $templates;
}
add_filter('page_template_hierarchy', 'zm_add_nested_page_templates');

/**
 * CSSとJavaScriptの読み込み
 *
 * @codex https://wpdocs.osdn.jp/%E3%83%8A%E3%83%93%E3%82%B2%E3%83%BC%E3%82%B7%E3%83%A7%E3%83%B3%E3%83%A1%E3%83%8B%E3%83%A5%E3%83%BC
 */
function my_script_init()
{
	wp_enqueue_script('jquery', '//code.jquery.com/jquery-3.6.0.min.js', '', "1.0.1", true);

	wp_enqueue_style('my', get_template_directory_uri() . '/css/styles.css', array(), filemtime(get_theme_file_path('/css/styles.css')), 'all');
	wp_enqueue_script('gsap', '//cdnjs.cloudflare.com/ajax/libs/gsap/3.9.1/gsap.min.js', '', "1.0.1", true);
	wp_enqueue_script('scrollTrigger', '//cdnjs.cloudflare.com/ajax/libs/gsap/3.9.1/ScrollTrigger.min.js', '', "1.0.1", true);
	wp_enqueue_script('js-gsap', get_template_directory_uri() . '/js/gsap.js', array('jquery'), filemtime(get_theme_file_path('/js/gsap.js')), true);

	if (is_front_page()) {
		wp_enqueue_style('swiper-css', get_template_directory_uri() . '/css/swiper-bundle.min.css', array(), filemtime(get_theme_file_path('/css/swiper-bundle.min.css')), 'all');
		wp_enqueue_script('js-swiper-bundle', get_template_directory_uri() . '/js/swiper.min.js', array('jquery'), filemtime(get_theme_file_path('/js/swiper.min.js')), true);
		wp_enqueue_script('js-swiper-init', get_template_directory_uri() . '/js/swiper.js', array('jquery'), filemtime(get_theme_file_path('/js/swiper.js')), true);
	}

	
	wp_enqueue_script('script', get_template_directory_uri() . '/js/script.js', array('jquery'), filemtime(get_theme_file_path('/js/script.js')), true);
}
add_action('wp_enqueue_scripts', 'my_script_init');







/**
 * メニューの登録
 *
 * @codex https://wpdocs.osdn.jp/%E9%96%A2%E6%95%B0%E3%83%AA%E3%83%95%E3%82%A1%E3%83%AC%E3%83%B3%E3%82%B9/register_nav_menus
 */
// function my_menu_init() {
// 	register_nav_menus(
// 		array(
// 			'global'  => 'ヘッダーメニュー',
// 			'utility' => 'ユーティリティメニュー',
// 			'drawer'  => 'ドロワーメニュー',
// 		)
// 	);
// }
// add_action( 'init', 'my_menu_init' );
/**
 * メニューの登録
 *
 * 参考：https://wpdocs.osdn.jp/%E9%96%A2%E6%95%B0%E3%83%AA%E3%83%95%E3%82%A1%E3%83%AC%E3%83%B3%E3%82%B9/register_nav_menus
 */


/**
 * ウィジェットの登録
 *
 * @codex http://wpdocs.osdn.jp/%E9%96%A2%E6%95%B0%E3%83%AA%E3%83%95%E3%82%A1%E3%83%AC%E3%83%B3%E3%82%B9/register_sidebar
 */
// function my_widget_init() {
// 	register_sidebar(
// 		array(
// 			'name'          => 'サイドバー',
// 			'id'            => 'sidebar',
// 			'before_widget' => '<div id="%1$s" class="p-widget %2$s">',
// 			'after_widget'  => '</div>',
// 			'before_title'  => '<div class="p-widget__title">',
// 			'after_title'   => '</div>',
// 		)
// 	);
// }
// add_action( 'widgets_init', 'my_widget_init' );


/**
 * アーカイブタイトル書き換え
 *
 * @param string $title 書き換え前のタイトル.
 * @return string $title 書き換え後のタイトル.
 */
function my_archive_title($title)
{

	if (is_home()) { /* ホームの場合 */
		$title = 'ブログ';
	} elseif (is_category()) { /* カテゴリーアーカイブの場合 */
		$title = '' . single_cat_title('', false) . '';
	} elseif (is_tag()) { /* タグアーカイブの場合 */
		$title = '' . single_tag_title('', false) . '';
	} elseif (is_post_type_archive()) { /* 投稿タイプのアーカイブの場合 */
		$title = '' . post_type_archive_title('', false) . '';
	} elseif (is_tax()) { /* タームアーカイブの場合 */
		$title = '' . single_term_title('', false);
	} elseif (is_search()) { /* 検索結果アーカイブの場合 */
		$title = '「' . esc_html(get_query_var('s')) . '」の検索結果';
	} elseif (is_author()) { /* 作者アーカイブの場合 */
		$title = '' . get_the_author() . '';
	} elseif (is_date()) { /* 日付アーカイブの場合 */
		$title = '';
		if (get_query_var('year')) {
			$title .= get_query_var('year') . '年';
		}
		if (get_query_var('monthnum')) {
			$title .= get_query_var('monthnum') . '月';
		}
		if (get_query_var('day')) {
			$title .= get_query_var('day') . '日';
		}
	}
	return $title;
};
add_filter('get_the_archive_title', 'my_archive_title');


/**
 * 抜粋文の文字数の変更
 *
 * @param int $length 変更前の文字数.
 * @return int $length 変更後の文字数.
 */
function my_excerpt_length($length)
{
	return 80;
}
add_filter('excerpt_length', 'my_excerpt_length', 999);
/**
 * 抜粋文の省略記法の変更
 *
 * @param string $more 変更前の省略記法.
 * @return string $more 変更後の省略記法.
 */
function my_excerpt_more($more)
{
	return '...';
}
add_filter('excerpt_more', 'my_excerpt_more');

function breadcrumb()
{
	$home = '<li class="c-breadcrumbs__list"><a class="c-breadcrumbs__link" href="' . get_bloginfo('url') . '" >HOME</a></li>';

	echo '<ul class="c-breadcrumbs__lists">';
	if (is_front_page()) {
		// トップページの場合
	} else if (is_category()) {
		// カテゴリページの場合
		$cat = get_queried_object();
		$cat_id = $cat->parent;
		$cat_list = array();
		while ($cat_id != 0) {
			$cat = get_category($cat_id);
			$cat_link = get_category_link($cat_id);
			array_unshift($cat_list, '<li class="c-breadcrumbs__list"><a class="c-breadcrumbs__link" href="' . $cat_link . '">' . $cat->name . '</a></li>');
			$cat_id = $cat->parent;
		}
		echo $home;
		echo '<li class="c-breadcrumbs__list c-breadcrumbs__arrow"><</li>';
		foreach ($cat_list as $value) {
			echo $value;
		}
		the_archive_title('<li class="c-breadcrumbs__list">', '</li>');
	} else if (is_archive()) {
		// 月別アーカイブ・タグページの場合
		echo $home;
		echo '<li class="c-breadcrumbs__list c-breadcrumbs__arrow"><</li>';
		the_archive_title('<li class="c-breadcrumbs__list">', '</li>');
	} else if (is_home()) {
		// 月別アーカイブ・タグページの場合
		echo $home;
		echo '<li class="c-breadcrumbs__list c-breadcrumbs__arrow"><</li>';
		the_archive_title('<li class="c-breadcrumbs__list">', '</li>');
	} else if (is_single()) {
		// 投稿ページの場合
		echo $home;
		echo '<li class="c-breadcrumbs__list c-breadcrumbs__arrow"><</li>';
		echo "<a href=" . "/blog-all" . ">ブログ</a>";
		echo '<li class="c-breadcrumbs__list c-breadcrumbs__arrow c-breadcrumbs__arrow--2"><</li>';
		the_title('<li class="c-breadcrumbs__list c-breadcrumbs__list--mt2">', '</li>');
	} else if (is_page()) {
		// 固定ページの場合
		echo $home;
		echo '<li class="c-breadcrumbs__list c-breadcrumbs__arrow"><</li>';
		the_title('<li class="c-breadcrumbs__list">', '</li>');
	} else if (is_search()) {
		// 検索ページの場合
		echo $home;
		echo '<li class="c-breadcrumbs__list c-breadcrumbs__arrow"><</li>';
		echo '<li class="c-breadcrumbs__list">「' . get_search_query() . '」の検索結果</li>';
	} else if (is_404()) {
		// 404ページの場合
		echo $home;
		echo '<li class="c-breadcrumbs__list c-breadcrumbs__arrow"><</li>';
		echo '<li class="c-breadcrumbs__list">ページが見つかりません</li>';
	}
	echo "</ul>";
}

// アーカイブの余計なタイトルを削除
add_filter('get_the_archive_title', function ($title) {
	if (is_category()) {
		$title = single_cat_title('', false);
	} elseif (is_tag()) {
		$title = single_tag_title('', false);
	} elseif (is_month()) {
		$title = single_month_title('', false);
	}
	return $title;
});

add_filter('wpcf7_autop_or_not', '__return_false');

// titleタグの削除
function remove_title_tag()
{
	remove_action('wp_head', '_wp_render_title_tag', 1);
}
add_action('init', 'remove_title_tag');

function zm_get_site_title_suffix()
{
	return '【公式】株式会社Z┃ハイヤー求人┃採用サイト';
}

function zm_normalize_meta_text($text)
{
	$text = is_string($text) ? $text : '';
	return preg_replace('/\s+/u', ' ', trim(wp_strip_all_tags($text)));
}

function zm_trim_meta_text($text, $length = 120)
{
	$text = zm_normalize_meta_text($text);
	if ($text === '') {
		return '';
	}

	if (function_exists('mb_strlen') && function_exists('mb_substr') && mb_strlen($text) > $length) {
		return mb_substr($text, 0, $length) . '…';
	}

	return $text;
}

function zm_get_singular_meta_description($post = null)
{
	$post = get_post($post);
	if (!is_object($post) || !isset($post->post_excerpt) || !isset($post->post_content)) {
		return '';
	}

	$excerpt = has_excerpt($post) ? $post->post_excerpt : get_the_excerpt($post);
	$excerpt = zm_trim_meta_text($excerpt);
	if ($excerpt !== '') {
		return $excerpt;
	}

	return zm_trim_meta_text($post->post_content);
}

function zm_get_meta_data()
{
	$site_suffix = zm_get_site_title_suffix();
	$default_description = 'Z-MOBILITY（株式会社Z）の採用・コーポレートサイトです。仕事について、会社情報、代表メッセージなどをご案内します。';
	$title = $site_suffix;
	$description = $default_description;

	if (is_front_page()) {
		return [
			'title' => $site_suffix,
			'description' => 'Zハイヤーはアルファード保有数都内最大級のハイヤー企業です。未経験者の方も高年収を目指せる環境が強み。ハイヤー転職なら当社へお任せください。',
		];
	}

	if (is_home()) {
		return [
			'title' => 'お知らせ | ' . $site_suffix,
			'description' => 'Z MOBILITYからの最新情報をお届けします。サービスのご案内、採用に関するお知らせなど、最新情報をご確認ください。',
		];
	}

	if (is_singular('post')) {
		return [
			'title' => get_the_title() . ' | ' . $site_suffix,
			'description' => zm_get_singular_meta_description(),
		];
	}

	if (is_page('work')) {
		return [
			'title' => '仕事について | ' . $site_suffix,
			'description' => 'Z MOBILITYのドライバーの仕事について詳しくご紹介します。仕事内容・ハイヤーの特徴・二種免許支援・教育体制・よくある質問など、働くイメージが広がるコンテンツを揃えています。',
		];
	}

	if (is_page('description')) {
		return [
			'title' => 'Z MOBILITYの仕事について | 仕事について | ' . $site_suffix,
			'description' => '流し営業なし、配車アプリ予約専門。トヨタ アルファードやクラウンで最上級のおもてなしを提供するZ MOBILITYのドライバーの仕事内容を詳しくご紹介します。',
		];
	}

	if (is_page('hire')) {
		return [
			'title' => 'Z MOBILITY のハイヤーとは | 仕事について | ' . $site_suffix,
			'description' => 'Z MOBILITYのハイヤーサービスについてご紹介します。タクシーとの違い、対応するお客様層、稼ぎやすい理由など、ハイヤードライバーとして働く魅力をわかりやすく解説します。',
		];
	}

	if (is_page('education')) {
		return [
			'title' => '二種免許支援・教育体制 | 仕事について | ' . $site_suffix,
			'description' => '未経験でも安心の約1ヶ月間の研修プログラム。二種免許の取得サポートから接客マナー・安全運転・Uberシステムまで、プロのドライバーとして活躍できる体制を整えています。',
		];
	}

	if (is_page('numbers')) {
		return [
			'title' => '数字で見るZ | 仕事について | ' . $site_suffix,
			'description' => 'Z MOBILITYのリアルなデータをご紹介。社員構成・転職理由・二種免許取得率・収入変化・有給取得率など、入社前に知っておきたい数字を公開しています。',
		];
	}

	if (is_page('faq')) {
		return [
			'title' => 'よくある質問 | 仕事について | ' . $site_suffix,
			'description' => 'Z MOBILITYの採用に関するよくある質問をまとめました。未経験・資格・勤務条件・研修・応募方法など、気になる疑問にお答えします。',
		];
	}

	if (is_page('interview')) {
		return [
			'title' => 'インタビュー動画 | ' . $site_suffix,
			'description' => '実際に働くZ MOBILITYのドライバーへのインタビュー動画を公開中。元ロケドライバー・元自衛隊・異業種転職など、さまざまなバックグラウンドを持つ先輩たちのリアルな声をご覧ください。',
		];
	}

	if (is_page('company')) {
		return [
			'title' => '会社情報 | ' . $site_suffix,
			'description' => '株式会社Zの会社情報ページです。代表メッセージ・会社概要をご覧いただけます。東京・銀座を拠点に、ハイヤー・タクシーサービスを展開しています。',
		];
	}

	if (is_page('message')) {
		return [
			'title' => '代表メッセージ | 会社情報 | ' . $site_suffix,
			'description' => 'ロイヤルリムジングループ 株式会社Z代表取締役・鈴木嘉規からのメッセージ。「すべての人を、豊かで楽しく」を理念に、プロフェッショナルドライバーとして働く魅力と想いをお伝えします。',
		];
	}

	if (is_page('information')) {
		return [
			'title' => '会社概要 | 会社情報 | ' . $site_suffix,
			'description' => '株式会社Zの会社概要ページです。社名・代表者・事業所・アクセス・グループ会社など、Z MOBILITYの基本情報をご確認いただけます。',
		];
	}

	if (is_page('privacy')) {
		return [
			'title' => 'プライバシーポリシー | ' . $site_suffix,
			'description' => '株式会社Zのプライバシーポリシーページです。お客様の個人情報の取り扱いおよび保護方針についてご説明しています。',
		];
	}

	if (is_page('conditions')) {
		return [
			'title' => '運送約款 | ' . $site_suffix,
			'description' => '株式会社Zの運送約款ページです。ハイヤー・タクシーサービスのご利用にあたっての規約・条件をご確認いただけます。',
		];
	}

	if (is_page(['contact', 'entry'])) {
		return [
			'title' => 'エントリー | ' . $site_suffix,
			'description' => 'Z MOBILITYのドライバー採用エントリーフォームです。必要事項をご入力のうえ、ご応募ください。',
		];
	}

	if (is_page('guidelines')) {
		return [
			'title' => '募集要項 | ' . $site_suffix,
			'description' => 'Z MOBILITYのドライバー募集要項ページです。給与・勤務時間・待遇・応募資格など、採用条件の詳細をご確認いただけます。',
		];
	}

	if (is_post_type_archive('column')) {
		return [
			'title' => 'コラム | ' . $site_suffix,
			'description' => 'ハイヤー・タクシードライバーの仕事や日常をお届けするZ MOBILITYのコラムページです。ドライバーのリアルな声、働き方のヒントなど役立つ情報を発信しています。',
		];
	}

	if (is_singular('column')) {
		return [
			'title' => get_the_title() . ' | コラム | ' . $site_suffix,
			'description' => zm_get_singular_meta_description(),
		];
	}

	if (is_tax('allcolumn_category')) {
		$term_name = single_term_title('', false);
		return [
			'title' => $term_name . ' | コラム | ' . $site_suffix,
			'description' => 'ハイヤー・タクシードライバーの仕事や日常をお届けするZ MOBILITYのコラムページです。ドライバーのリアルな声、働き方のヒントなど役立つ情報を発信しています。',
		];
	}

	if (is_category()) {
		$term_name = single_cat_title('', false);
		return [
			'title' => $term_name . ' | お知らせ | ' . $site_suffix,
			'description' => 'Z MOBILITYからの最新情報をお届けします。サービスのご案内、採用に関するお知らせなど、最新情報をご確認ください。',
		];
	}

	return [
		'title' => $title,
		'description' => $description,
	];
}


// 管理画面上「投稿」の名前変更
function Change_menulabel()
{
	global $menu;
	global $submenu;
	$name = 'お知らせ';
	$menu[5][0] = $name;
	$submenu['edit.php'][5][0] = $name . '一覧';
	$submenu['edit.php'][10][0] = '新しい' . $name;
}
function Change_objectlabel()
{
	global $wp_post_types;
	$name = 'お知らせ';
	$labels = &$wp_post_types['post']->labels;
	$labels->name = $name;
	$labels->singular_name = $name;
	$labels->add_new = _x('追加', $name);
	$labels->add_new_item = $name . 'の新規追加';
	$labels->edit_item = $name . 'の編集';
	$labels->new_item = '新規' . $name;
	$labels->view_item = $name . 'を表示';
	$labels->search_items = $name . 'を検索';
	$labels->not_found = $name . 'が見つかりませんでした';
	$labels->not_found_in_trash = 'ゴミ箱に' . $name . 'は見つかりませんでした';
}
add_action('init', 'Change_objectlabel');
add_action('admin_menu', 'Change_menulabel');

//ログイン画面のロゴ変更
function login_logo()
{
	echo '<style type="text/css">
	  #login h1 a {
		background: url(' . get_template_directory_uri() . '/images/common/login_logo.png) no-repeat top center;
		background-size:100% auto;
		width: 70px; //ログインの幅
		height: 70px; //ログインの高さ
	  }
	  body{
		background: url(' . get_template_directory_uri() . '/images/top/mv_1.webp) no-repeat top center;
		background-color:rgba(255,255,255,0.5);
		background-blend-mode:lighten;
		background-size: cover;
		
	  }
	</style>';
}
add_action('login_head', 'login_logo');

function custom_pagination()
{
	global $wp_query;
	$big = 999999999;
	$pages = paginate_links(array(
		'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
		'format' => '?paged=%#%',
		'current' => max(1, get_query_var('paged')),
		'total' => $wp_query->max_num_pages,
		'type'  => 'array',
		'prev_next'   => true,
		'prev_text'   => '<',
		'next_text'   => '>',
	));
	if (is_array($pages)) {
		$paged = (get_query_var('paged') == 0) ? 1 : get_query_var('paged');
		echo '<div class="p-work__pager p-pager"><ul class="p-pager__lists">';
		foreach ($pages as $page) {
			echo "<li class='p-pager__list'>$page</li>";
		}
		echo '</ul></div>';
	}
}

function exclude_multiple_categories_from_homepage($query)
{
	if ($query->is_home() && $query->is_main_query()) {
		$query->set('cat', '-1,-8,-9,-10');
	}
}
add_action('pre_get_posts', 'exclude_multiple_categories_from_homepage');

add_filter('wpcf7_validate_text', 'custom_hiragana_validation_filter', 20, 2);
add_filter('wpcf7_validate_text*', 'custom_hiragana_validation_filter', 20, 2);

function custom_hiragana_validation_filter($result, $tag)
{
	if ('your-hiragana-field' == $tag->name) {
		$value = isset($_POST[$tag->name]) ? trim(wp_unslash(strtr((string)$_POST[$tag->name], "\n", " "))) : '';

		if (!preg_match("/^[ぁ-ん]+$/u", $value)) {
			$result->invalidate($tag, "ひらがなで入力してください。");
		}
	}

	return $result;
}

//投稿タイプの作成(カスタム投稿)
register_post_type(
	'column',
	array(
		'labels' => array(
			'name' => __('コラム'),
			'singular_name' => __('コラム')
		),
		'supports' => array(
			'title',
			'editor',
			'author',
			'thumbnail',
			'excerpt',
			'custom-fields',
			'comments',
			'categories'
		),
		'public' => true,
		'has_archive' => true,
		'show_in_rest' => true,
	)
);
register_taxonomy('allcolumn_category', array('column'), array(
	'hierarchical' => true,
	'label' => 'カテゴリー',
	'show_ui' => true,
	'public' => true,
	'show_in_rest' => true,
));
register_taxonomy('allcolumn_tag', 'column', array(
	'hierarchical' => false,
	'label' => 'タグ',
	'show_ui' => true,
	'public' => true,
	'show_in_rest' => true,
));

add_filter('body_class', function ($classes) {
	if (is_front_page()) {
		$classes[] = 'home';
	}
	return $classes;
});

/**
 * WebP画像のサポートを追加
 */
function enable_webp_upload($mimes)
{
	$mimes['webp'] = 'image/webp';
	return $mimes;
}
add_filter('mime_types', 'enable_webp_upload');

// WebP画像のプレビュー表示を有効化
function webp_is_displayable($result, $path)
{
	if ($result === false) {
		$displayable_image_types = array(IMAGETYPE_WEBP);
		$info = @getimagesize($path);

		if (empty($info)) {
			$result = false;
		} elseif (!in_array($info[2], $displayable_image_types)) {
			$result = false;
		} else {
			$result = true;
		}
	}

	return $result;
}
add_filter('file_is_displayable_image', 'webp_is_displayable', 10, 2);

function zm_register_column_acf_fields()
{
	if (!function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key' => 'group_zm_column_single',
		'title' => 'コラム詳細',
		'fields' => array(
			array(
				'key' => 'field_zm_column_single_message',
				'label' => '入力ガイド',
				'name' => '',
				'type' => 'message',
				'message' => 'リード文は「抜粋」、メイン画像は「アイキャッチ画像」を使用します。プロフィールは下の「プロフィール」カスタムフィールドから入力してください。本文は各セクション内の「本文ブロック」で、テキスト・画像・白背景ボックスを並び順どおりに追加できます。FAQの下に追加したい内容は「FAQ下ブロック」から入力してください。カテゴリ表示を上書きしたい場合だけ「表示カテゴリ名」を入力してください。',
				'new_lines' => 'wpautop',
				'esc_html' => 0,
			),
			array(
				'key' => 'field_zm_column_display_category',
				'label' => '表示カテゴリ名',
				'name' => 'column_display_category',
				'type' => 'text',
				'instructions' => '未入力時は投稿に設定されたタクソノミー名を表示します。',
				'required' => 0,
				'default_value' => '',
			),
			array(
				'key' => 'field_zm_column_profile',
				'label' => 'プロフィール',
				'name' => 'column_profile',
				'type' => 'repeater',
				'layout' => 'block',
				'button_label' => 'プロフィールを追加',
				'sub_fields' => array(
					array(
						'key' => 'field_zm_column_profile_label',
						'label' => '項目名',
						'name' => 'label',
						'type' => 'text',
						'required' => 1,
					),
					array(
						'key' => 'field_zm_column_profile_value',
						'label' => '内容',
						'name' => 'value',
						'type' => 'textarea',
						'required' => 1,
						'rows' => 3,
						'new_lines' => 'br',
					),
				),
			),
			array(
				'key' => 'field_zm_column_sections',
				'label' => '本文セクション',
				'name' => 'column_sections',
				'type' => 'repeater',
				'layout' => 'block',
				'button_label' => 'セクションを追加',
				'sub_fields' => array(
					array(
						'key' => 'field_zm_column_section_title',
						'label' => 'セクションタイトル',
						'name' => 'title',
						'type' => 'text',
						'required' => 1,
					),
					array(
						'key' => 'field_zm_column_section_index_title',
						'label' => '目次タイトル',
						'name' => 'index_title',
						'type' => 'text',
						'instructions' => '未入力時はセクションタイトルを使用します。',
						'required' => 0,
					),
					array(
						'key' => 'field_zm_column_section_content_blocks',
						'label' => '本文ブロック',
						'name' => 'content_blocks',
						'type' => 'flexible_content',
						'button_label' => 'ブロックを追加',
						'instructions' => 'テキスト・画像・白背景ボックスを、表示したい順番どおりに追加してください。',
						'layouts' => array(
							'layout_zm_column_section_text' => array(
								'key' => 'layout_zm_column_section_text',
								'name' => 'text',
								'label' => 'テキスト',
								'display' => 'block',
								'sub_fields' => array(
									array(
										'key' => 'field_zm_column_section_content_text',
										'label' => '本文テキスト',
										'name' => 'text',
										'type' => 'textarea',
										'required' => 1,
										'rows' => 4,
										'new_lines' => 'br',
									),
								),
							),
							'layout_zm_column_section_image' => array(
								'key' => 'layout_zm_column_section_image',
								'name' => 'image',
								'label' => '画像',
								'display' => 'block',
								'sub_fields' => array(
									array(
										'key' => 'field_zm_column_section_content_image',
										'label' => '画像',
										'name' => 'image',
										'type' => 'image',
										'required' => 1,
										'return_format' => 'array',
										'preview_size' => 'medium',
										'library' => 'all',
									),
								),
							),
							'layout_zm_column_section_quote_box' => array(
								'key' => 'layout_zm_column_section_quote_box',
								'name' => 'quote_box',
								'label' => '白背景ボックス',
								'display' => 'block',
								'sub_fields' => array(
									array(
										'key' => 'field_zm_column_section_content_quote_text',
										'label' => 'ボックス内テキスト',
										'name' => 'text',
										'type' => 'textarea',
										'required' => 1,
										'rows' => 4,
										'new_lines' => 'br',
									),
								),
							),
						),
					),
				),
			),
			array(
				'key' => 'field_zm_column_faq_heading',
				'label' => 'FAQ見出し',
				'name' => 'column_faq_heading',
				'type' => 'text',
				'default_value' => 'その他（FAQ）',
			),
			array(
				'key' => 'field_zm_column_faq_items',
				'label' => 'FAQ',
				'name' => 'column_faq_items',
				'type' => 'repeater',
				'layout' => 'block',
				'button_label' => 'FAQを追加',
				'sub_fields' => array(
					array(
						'key' => 'field_zm_column_faq_question',
						'label' => '質問',
						'name' => 'question',
						'type' => 'text',
						'required' => 1,
					),
					array(
						'key' => 'field_zm_column_faq_answer',
						'label' => '回答',
						'name' => 'answer',
						'type' => 'textarea',
						'required' => 1,
						'rows' => 4,
						'new_lines' => 'br',
					),
				),
			),
			array(
				'key' => 'field_zm_column_after_faq_blocks',
				'label' => 'FAQ下ブロック',
				'name' => 'column_after_faq_blocks',
				'type' => 'flexible_content',
				'button_label' => 'ブロックを追加',
				'instructions' => 'FAQセクションの下に表示する内容です。テキスト・画像・白背景ボックスを並び順どおりに追加してください。',
				'layouts' => array(
					'layout_zm_column_after_faq_text' => array(
						'key' => 'layout_zm_column_after_faq_text',
						'name' => 'text',
						'label' => 'テキスト',
						'display' => 'block',
						'sub_fields' => array(
							array(
								'key' => 'field_zm_column_after_faq_text',
								'label' => '本文テキスト',
								'name' => 'text',
								'type' => 'textarea',
								'required' => 1,
								'rows' => 4,
								'new_lines' => 'br',
							),
						),
					),
					'layout_zm_column_after_faq_image' => array(
						'key' => 'layout_zm_column_after_faq_image',
						'name' => 'image',
						'label' => '画像',
						'display' => 'block',
						'sub_fields' => array(
							array(
								'key' => 'field_zm_column_after_faq_image',
								'label' => '画像',
								'name' => 'image',
								'type' => 'image',
								'required' => 1,
								'return_format' => 'array',
								'preview_size' => 'medium',
								'library' => 'all',
							),
						),
					),
					'layout_zm_column_after_faq_quote_box' => array(
						'key' => 'layout_zm_column_after_faq_quote_box',
						'name' => 'quote_box',
						'label' => '白背景ボックス',
						'display' => 'block',
						'sub_fields' => array(
							array(
								'key' => 'field_zm_column_after_faq_quote_text',
								'label' => 'ボックス内テキスト',
								'name' => 'text',
								'type' => 'textarea',
								'required' => 1,
								'rows' => 4,
								'new_lines' => 'br',
							),
						),
					),
				),
			),
		),
		'location' => array(
			array(
				array(
					'param' => 'post_type',
					'operator' => '==',
					'value' => 'column',
				),
			),
		),
		'menu_order' => 0,
		'position' => 'normal',
		'style' => 'default',
		'label_placement' => 'top',
		'instruction_placement' => 'label',
		'active' => true,
		'show_in_rest' => 1,
	));
}
add_action('acf/init', 'zm_register_column_acf_fields');
