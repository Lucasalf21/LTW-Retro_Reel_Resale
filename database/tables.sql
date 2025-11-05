PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS Messages;
DROP TABLE IF EXISTS Chat;
DROP TABLE IF EXISTS OrderItem_Assoc;
DROP TABLE IF EXISTS Order_;
DROP TABLE IF EXISTS WishList;
DROP TABLE IF EXISTS ShoppingCart;
DROP TABLE IF EXISTS Review;
DROP TABLE IF EXISTS Item;
DROP TABLE IF EXISTS User;
DROP TABLE IF EXISTS Category;

CREATE TABLE Category (
                          id_category INTEGER PRIMARY KEY AUTOINCREMENT,
                          name_ TEXT UNIQUE NOT NULL
);

CREATE TABLE User (
                      id_user INTEGER PRIMARY KEY AUTOINCREMENT UNIQUE NOT NULL,
                      name TEXT NOT NULL,
                      user_name TEXT NOT NULL,
                      email TEXT NOT NULL,
                      password TEXT NOT NULL,
                      profile_image TEXT,
                      isAdmin BOOLEAN NOT NULL
);

CREATE TABLE Item (
                      id_item INTEGER PRIMARY KEY AUTOINCREMENT,
                      name_ TEXT NOT NULL,
                      price FLOAT CHECK (price > 0) NOT NULL,
                      condition TEXT,
                      year_item NUMERIC,
                      sold BOOLEAN,
                      photo TEXT,
                      id_seller INTEGER,
                      category TEXT,
                      FOREIGN KEY (id_seller) REFERENCES User(id_user),
                      FOREIGN KEY (category) REFERENCES Category(name_)
);

CREATE TABLE Review (
                        id_review INTEGER PRIMARY KEY AUTOINCREMENT,
                        like_ BOOLEAN,
                        comment TEXT,
                        item INTEGER,
                        FOREIGN KEY (item) REFERENCES Item(id_item)
);

CREATE TABLE ShoppingCart (
                              user_id INTEGER,
                              item_id INTEGER,
                              PRIMARY KEY (user_id, item_id),
                              FOREIGN KEY (user_id) REFERENCES User(id_user),
                              FOREIGN KEY (item_id) REFERENCES Item(id_item)
);

CREATE TABLE WishList (
                          user_id INTEGER,
                          item_id INTEGER,
                          PRIMARY KEY (user_id, item_id),
                          FOREIGN KEY (user_id) REFERENCES User(id_user),
                          FOREIGN KEY (item_id) REFERENCES Item(id_item)
);

CREATE TABLE Order_ (
                        id_order INTEGER PRIMARY KEY AUTOINCREMENT,
                        client INTEGER,
                        address_ TEXT NOT NULL,
                        FOREIGN KEY (client) REFERENCES User(id_user)
);

CREATE TABLE OrderItem_Assoc (
                                 order_ INTEGER,
                                 item INTEGER,
                                 PRIMARY KEY (order_, item),
                                 FOREIGN KEY (order_) REFERENCES Order_(id_order),
                                 FOREIGN KEY (item) REFERENCES Item(id_item)
);

CREATE TABLE Chat (
                      chat_id INTEGER PRIMARY KEY AUTOINCREMENT,
                      user1_id INTEGER NOT NULL,
                      user2_id INTEGER NOT NULL,
                      sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                      FOREIGN KEY (user1_id) REFERENCES User(id_user),
                      FOREIGN KEY (user2_id) REFERENCES User(id_user)
);

CREATE TABLE Messages (
                          message_id INTEGER PRIMARY KEY AUTOINCREMENT,
                          chat_id INTEGER NOT NULL,
                          sender_id INTEGER NOT NULL,
                          content TEXT NOT NULL,
                          sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                          FOREIGN KEY (chat_id) REFERENCES Chat(chat_id),
                          FOREIGN KEY (sender_id) REFERENCES User(id_user)
);

INSERT INTO User (name, user_name, email, password, profile_image, isAdmin) VALUES
                                                                                ('Alice Smith', 'alice_smith', 'alice@example.com', 'password123', 'default.jpg', 0),
                                                                                ('Bob Johnson', 'bob_j', 'bob@example.com', 'securepass456', 'default.jpg', 1),
                                                                                ('Charlie Brown', 'charlie_b', 'charlie@example.com', 'charlie789', 'default.jpg', 1),
                                                                                ('Dana White', 'dana_w', 'dana@example.com', 'danapass321', 'default.jpg', 0),
                                                                                ('Eve Davis', 'eve_d', 'eve@example.com', 'evesecret987', 'default.jpg', 1);

INSERT INTO Category (name_) VALUES
                                 ('Vinyl'),
                                 ('DVD'),
                                 ('Radio'),
                                 ('CD');

INSERT INTO Item (name_, price, condition, year_item, sold, photo, id_seller, category) VALUES
                                                                                            ('Californication', 20.00, 'Almost new', 2023, 1, 'icon.png', 1, 'CD'),
                                                                                            ('Fado Malcriado 3', 10.00, 'Good', 2020, 0, 'icon.png', 2, 'Vinyl'),
                                                                                            ('Um Percurso', 50.00, 'Good', 2020, 1, 'icon.png', 3, 'CD'),
                                                                                            ('Radiohead', 10.00, 'Used', 2017, 0, 'icon.png', 4, 'CD'),
                                                                                            ('Fado Malcriado 4', 12.00, 'Almost new', 2022, 1, 'icon.png', 2, 'Vinyl'),
                                                                                            ('Classical Music Collection', 30.00, 'New', 2021, 0, 'icon.png', 3, 'CD'),
                                                                                            ('Vintage Radio', 60.00, 'Good', 2019, 1, 'icon.png', 4, 'Radio'),
                                                                                            ('Rock Classics', 15.00, 'Used', 2018, 0, 'icon.png', 1, 'CD');


INSERT INTO Review (like_, comment, item) VALUES
                                              (1, 'Great product!', 1),
                                              (1, 'Could be better, but satisfied.', 2),
                                              (0, 'Not satisfied with the product quality.', 3),
                                              (1, 'Very satisfied', 4);

INSERT INTO WishList (user_id, item_id) VALUES
                                            (1, 1),
                                            (1, 2),
                                            (2, 3),
                                            (3, 4),
                                            (4, 3);

INSERT INTO ShoppingCart (user_id, item_id) VALUES
                                                (1, 1),
                                                (1, 3),
                                                (2, 3),
                                                (3, 4),
                                                (4, 3);

INSERT INTO Order_ (client, address_) VALUES
                                          (1, 'Happy Street 39'),
                                          (2, 'Unhappy Street 96');

INSERT INTO OrderItem_Assoc (order_, item) VALUES
                                               (1, 1),
                                               (1, 2),
                                               (2, 3),
                                               (2, 4);

INSERT INTO Chat (user1_id, user2_id) VALUES
                                          (1, 2),
                                          (3, 4),
                                          (5, 1);

INSERT INTO Messages (chat_id, sender_id, content) VALUES
                                                       (1, 1, 'Hello!'),
                                                       (1, 2, 'Hi!'),
                                                       (2, 3, 'Hey!'),
                                                       (2, 4, 'Hello!'),
                                                       (3, 5, 'Hi!'),
                                                       (3, 1, 'Hello!');
