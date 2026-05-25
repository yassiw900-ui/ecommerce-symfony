<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $data = [
            ['Electronics', 'Headphones, speakers, gadgets and more', [
                ['Wireless Headphones', 'Premium sound quality with noise cancellation.', '79.99'],
                ['Bluetooth Speaker', 'Portable speaker with 360 sound.', '59.99'],
                ['Wireless Mouse', 'Ergonomic wireless mouse.', '29.99'],
                ['Mechanical Keyboard', 'RGB mechanical keyboard.', '89.99'],
            ]],
            ['Fashion', 'Clothing, accessories and footwear', [
                ['Classic Leather Jacket', 'Genuine leather jacket.', '149.99'],
                ['Running Shoes', 'Lightweight running shoes.', '99.99'],
            ]],
            ['Home & Garden', 'Furniture, decor and gardening tools', [
                ['Smart Plant Sensor', 'Monitor your plant health.', '34.99'],
                ['Desk Lamp', 'LED desk lamp with USB charging.', '45.99'],
            ]],
            ['Sports & Fitness', 'Workout gear and equipment', [
                ['Yoga Mat Premium', 'Non-slip yoga mat.', '29.99'],
                ['Resistance Bands', 'Set of 5 resistance bands.', '19.99'],
            ]],
            ['Books', 'Fiction, non-fiction and educational', [
                ['Web Development Guide', 'Complete web dev handbook.', '24.99'],
                ['Clean Code', 'Best practices for writing clean code.', '34.99'],
            ]],
        ];

        foreach ($data as [$name, $desc, $products]) {
            $category = new Category();
            $category->setName($name)->setDescription($desc);
            $manager->persist($category);

            foreach ($products as [$pName, $pDesc, $pPrice]) {
                $product = new Product();
                $product->setName($pName)->setDescription($pDesc)->setPrice($pPrice)->setCategory($category);
                $manager->persist($product);
            }
        }

        $manager->flush();
    }
}
