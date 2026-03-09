<?php
session_start();
require_once 'config.php';

$pageTitle = "Creators - Sheetly";
require_once __DIR__ . "/partials/header.php"; // ✅ อยู่ root ใช้แบบนี้

$sql = "SELECT 
            u.user_id, 
            w.pen_name, 
            w.bio,
            (SELECT COUNT(*) FROM seller s WHERE s.user_id = u.user_id) as total_sheets
        FROM users u 
        INNER JOIN writer w ON u.user_id = w.user_id 
        ORDER BY total_sheets DESC";

$result = mysqli_query($conn, $sql);
?>

<style>
  /* ✅ ย้าย CSS มาไว้ตรงนี้ (เพราะ header.php เปิด <head> ไว้แล้ว) */
  :root {
    --primary-pink: #ff4d8d;
    --soft-pink: #fff0f5;
    --bg-gray: #fcfcfd;
    --text-dark: #2d3436;
  }

  * {
    box-sizing: border-box;
    transition: all .3s ease
  }

  body {
    font-family: 'Kanit', sans-serif;
    background: var(--bg-gray);
    margin: 0;
    color: var(--text-dark)
  }

  .hero {
    text-align: center;
    padding: 250px 20px;
    background: linear-gradient(180deg, #fff 0%, #f9f9fb 100%);
    border-bottom: 1px solid #f1f1f1
  }

  .hero h1 {
    font-size: 2.5rem;
    margin: 0;
    background: linear-gradient(90deg, #2d3436, #ff4d8d);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent
  }

  .hero p {
    color: #636e72;
    font-size: 1.1rem;
    margin-top: 10px
  }

  .btn-become {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 24px;
    background: var(--soft-pink);
    color: var(--primary-pink);
    text-decoration: none;
    border-radius: 12px;
    font-weight: 500;
    font-size: .95rem
  }

  .btn-become:hover {
    background: var(--primary-pink);
    color: #fff;
    transform: translateY(-2px)
  }

  .author-container {
    max-width: 1200px;
    margin: 50px auto;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
    padding: 0 5%
  }

  .author-card {
    background: #fff;
    border-radius: 24px;
    padding: 35px 25px;
    text-align: center;
    border: 1px solid #f1f3f5;
    box-shadow: 0 10px 20px rgba(0, 0, 0, .02)
  }

  .author-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(255, 77, 141, .1);
    border-color: var(--soft-pink)
  }

  .author-img {
    width: 90px;
    height: 90px;
    background: linear-gradient(135deg, var(--primary-pink), #ff7675);
    color: #fff;
    border-radius: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
    margin: 0 auto 20px;
    box-shadow: 0 8px 15px rgba(255, 77, 141, .2)
  }

  .author-name {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 8px;
    color: #2d3436
  }

  .author-bio {
    color: #b2bec3;
    font-size: .9rem;
    line-height: 1.5;
    height: 45px;
    overflow: hidden;
    margin-bottom: 20px
  }

  .badge-works {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f0f7ff;
    color: #0984e3;
    padding: 6px 16px;
    border-radius: 50px;
    font-size: .8rem;
    font-weight: 500
  }

  .btn-view {
    display: block;
    margin-top: 25px;
    padding: 14px;
    background: #1a1a1a;
    color: #fff;
    text-decoration: none;
    border-radius: 16px;
    font-size: .95rem;
    font-weight: 500
  }

  .btn-view:hover {
    background: #000;
    letter-spacing: .5px
  }

  .empty-state {
    grid-column: 1/-1;
    text-align: center;
    padding: 100px 0;
    color: #b2bec3
  }

  .empty-state i {
    font-size: 4rem;
    margin-bottom: 20px;
    opacity: .5
  }
</style>

<header class="hero">
  <h1>Creators & Authors</h1>
  <p>แหล่งรวมสรุปชีทจากปลายปากกานักเขียนคุณภาพ</p>
  <a href="become_writer.php" class="btn-become">
    <i class="fas fa-feather-alt"></i> อยากลงขายสรุปบ้าง? สมัครที่นี่
  </a>
</header>

<?php require_once __DIR__ . "/partials/footer.php"; ?>