<?php
/**
 * WordPressのfunctions.php = ReactのApp.jsやsetupファイルみたいなもの
 * テーマの初期設定や機能の有効化を行う「設定ファイル」
 * 
 * Reactで例えると：
 * - add_action() = useEffect()やイベントリスナー
 * - add_theme_support() = useState()で機能を有効化する感じ
 * - register_nav_menus() = コンポーネントを登録する感じ
 */

/**
 * テーマの初期設定を行う関数
 * Reactで例えると：useEffect(() => { ... }, []) みたいな初期化処理
 */
function my_theme_setup() {
    // アイキャッチ画像機能を有効化
    // Reactで例えると：const [postThumbnails, setPostThumbnails] = useState(true)
    // 「投稿に画像を設定できる機能をONにする」という設定
    add_theme_support('post-thumbnails');
    
    // タイトルタグの自動生成を有効化
    // Reactで例えると：const [titleTag, setTitleTag] = useState(true)
    // 「<title>タグを自動で生成してくれる機能をONにする」という設定
    add_theme_support('title-tag');
    
    // メニューを登録（Reactで例えると：コンポーネントを登録する感じ）
    // register_nav_menus() = React Routerでルートを登録する感じ
    // 'primary' = メニューのID（Reactのコンポーネント名みたいなもの）
    // 'メインメニュー' = 管理画面で表示される名前（ラベル）
    register_nav_menus([
        'primary' => 'メインメニュー',
    ]);
}

/**
 * WordPressの「after_setup_theme」というイベントが発生した時に
 * my_theme_setup()関数を実行する
 * 
 * Reactで例えると：
 * useEffect(() => {
 *   myThemeSetup();
 * }, []); // マウント時に1回だけ実行
 * 
 * または：
 * window.addEventListener('afterSetupTheme', myThemeSetup);
 */
add_action('after_setup_theme', 'my_theme_setup');

/**
 * CSSやJavaScriptファイルを読み込む関数
 * Reactで例えると：import './style.css' みたいなもの
 */
function my_theme_scripts() {
    // style.cssを読み込む
    // Reactで例えると：import styles from './style.css'
    // wp_enqueue_style() = Reactのimport文みたいなもの
    // 'my-theme-style' = スタイルのID（Reactのimport名みたいなもの）
    // get_stylesheet_uri() = style.cssのパスを取得（Reactの'./style.css'みたいなもの）
    wp_enqueue_style('my-theme-style', get_stylesheet_uri());
}

/**
 * WordPressの「wp_enqueue_scripts」というイベントが発生した時に
 * my_theme_scripts()関数を実行する
 * 
 * Reactで例えると：
 * useEffect(() => {
 *   myThemeScripts();
 * }, []); // ページ読み込み時に実行
 * 
 * または：
 * window.addEventListener('wpEnqueueScripts', myThemeScripts);
 */
add_action('wp_enqueue_scripts', 'my_theme_scripts');
?>
