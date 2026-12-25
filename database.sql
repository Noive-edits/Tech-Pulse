-- TechPulse - Tech News Portal | Grade 3 Programming Project | Novier Emad
-- Import in phpMyAdmin: Import tab > choose this file > Go
CREATE DATABASE IF NOT EXISTS techpulse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE techpulse;

DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE posts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  content TEXT NOT NULL,
  status ENUM('published','draft') NOT NULL DEFAULT 'published',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_posts_category FOREIGN KEY (category_id)
    REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (name) VALUES
('Artificial Intelligence'), ('Web Development'), ('Programming'), ('Gadgets');

INSERT INTO posts (category_id, title, content, status, created_at) VALUES
(1, 'AI Assistants Are Changing How Students Learn',
 'AI assistants can explain hard topics step by step, help check homework, and suggest practice questions.\n\nThey are most useful when students try the problem first and then ask for hints. Always double-check the answers, and remember that learning means understanding, not just copying.\n\nUsed well, an AI assistant is like a patient tutor that is available at any hour.', 'published', '2026-11-20 10:00:00'),
(1, 'What Is Machine Learning?',
 'Machine learning is a way of teaching computers using examples instead of writing every rule by hand.\n\nFor example, a program can look at thousands of cat and dog photos and learn to tell them apart. The more good examples it sees, the better it gets.\n\nThis is the idea behind spam filters, voice assistants, and recommendation systems.', 'published', '2026-11-18 09:30:00'),
(2, 'Why PHP and MySQL Still Power Much of the Web',
 'PHP runs on a huge number of websites, including many content management systems. Together with MySQL it makes it easy to store information and show it on a page.\n\nLearning them teaches you how dynamic websites really work: forms, databases, sessions, and pages that change with data.\n\nModern frameworks such as Laravel are built on the same ideas, so the basics you learn now will stay useful.', 'published', '2026-11-17 14:00:00'),
(2, 'Laravel or React: Which Should You Learn First?',
 'Laravel is a PHP framework that handles the server side: routes, databases, and security. React is a JavaScript library for building interactive user interfaces.\n\nThey solve different problems and work well together. If you want to understand how data is stored and served, start with PHP and Laravel. If you love building screens people click on, start with React.\n\nMany full-stack developers learn both.', 'published', '2026-11-15 11:15:00'),
(2, 'Responsive Design in Three Simple Rules',
 '1. Start with the phone layout first.\n2. Use flexible units and a grid instead of fixed pixel widths.\n3. Test on real devices, not only on your big screen.\n\nFrameworks like Bootstrap and Tailwind CSS give you ready-made tools for all three.', 'published', '2026-11-12 16:45:00'),
(3, 'Five Tips for Writing Clean Code',
 '1. Use clear names for variables.\n2. Keep functions short.\n3. Add comments where the idea is not obvious.\n4. Do not repeat yourself.\n5. Test your code often.\n\nClean code is easier to read, fix, and share with other developers.', 'published', '2026-11-10 08:20:00'),
(4, 'Foldable Phones: Are They Worth It?',
 'Foldable phones offer a big screen that fits in your pocket. However, they usually cost more and can be less durable than normal phones.\n\nThink about how you use your phone before deciding. If you mostly read and watch videos, the larger screen may be worth it.', 'published', '2026-11-06 13:10:00'),
(4, 'Draft: Next-Generation Wireless Earbuds',
 'This is a draft post. It is saved in the database but is not shown to visitors until its status is changed to published.', 'draft', '2026-11-21 18:00:00');
