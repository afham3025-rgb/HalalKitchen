<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- users (password for all: "password") ----------
        $admin = User::create([
            'name' => 'Admin HalalKitchen', 'email' => 'admin@halalkitchen.test',
            'password' => Hash::make('password'), 'role' => 'admin',
        ]);

        $members = collect([
            ['Aisyah Rahman', 'aisyah@halalkitchen.test'],
            ['Hana Yusof', 'hana@halalkitchen.test'],
            ['Ali Hassan', 'ali@halalkitchen.test'],
        ])->map(fn ($u) => User::create([
            'name' => $u[0], 'email' => $u[1],
            'password' => Hash::make('password'), 'role' => 'member',
        ]));

        // ---------- categories ----------
        $cats = collect([
            'Breakfast' => 'Start your day the halal way.',
            'Main Dish' => 'Rice, noodles, curries and more.',
            'Dessert'   => 'Kuih, cakes and sweet treats.',
            'Drinks'    => 'Hot and cold beverages.',
            'Snacks'    => 'Light bites and tea-time favourites.',
        ])->map(fn ($desc, $name) => Category::create(['name' => $name, 'description' => $desc]));

        // ---------- recipes ----------
        $recipes = [
            ['Nasi Lemak Kampung', 'Breakfast', 0, 'Fragrant coconut rice served with sambal, crispy anchovies, egg and cucumber.',
             "2 cups jasmine rice\n1 cup thick coconut milk\n3 pandan leaves\n1 tsp salt\n1 cup halal-certified dried anchovies\n4 boiled eggs\n1 cucumber, sliced\nSambal tumis (store-bought halal or homemade)",
             "Rinse the rice and cook it with coconut milk, pandan leaves and salt.\nFry the anchovies until golden and crispy.\nPrepare the sambal and boil the eggs.\nPlate the rice with sambal, anchovies, egg and cucumber.", 45, 4, 'approved'],
            ['Sup Ayam Hangat', 'Main Dish', 1, 'A warm and comforting Malaysian-style chicken soup with root vegetables.',
             "1 whole chicken, cut into pieces\n3 potatoes\n2 carrots\n1 onion\n3 cloves garlic\n2 cm ginger\nStar anise, cloves and cinnamon\nFried shallots and spring onion to garnish",
             "Saute onion, garlic and ginger with the spices until fragrant.\nAdd chicken and enough water to cover, then simmer for 30 minutes.\nAdd potatoes and carrots and cook until soft.\nSeason with salt and top with fried shallots.", 50, 4, 'approved'],
            ['Kuih Lapis Sago', 'Dessert', 2, 'Colourful steamed layered kuih with a soft, chewy texture.',
             "1 cup rice flour\n1/2 cup tapioca flour\n2 cups coconut milk\n1 cup sugar\n1 tsp pandan paste\nFood colouring (halal)",
             "Mix the flours, sugar and coconut milk into a smooth batter.\nDivide the batter and colour half of it.\nSteam one thin layer at a time for 5 minutes each.\nLet it cool completely before cutting.", 70, 8, 'approved'],
            ['Teh Tarik Mamak', 'Drinks', 0, 'Frothy pulled milk tea, just like at the mamak stall.',
             "3 tbsp black tea leaves\n2 cups hot water\n4 tbsp sweetened condensed milk\nEvaporated milk to taste",
             "Steep the tea leaves in hot water for 5 minutes and strain.\nAdd condensed and evaporated milk.\nPour back and forth between two jugs until frothy.\nServe hot.", 10, 2, 'approved'],
            ['Roti Jala dengan Kari Ayam', 'Main Dish', 1, 'Lacy net pancakes served with a rich chicken curry.',
             "2 cups flour\n2 eggs\n1 3/4 cups coconut milk\nTurmeric powder\nChicken curry (chicken, curry powder, potatoes, onion)",
             "Mix the flour, eggs, coconut milk and turmeric into a smooth batter.\nPour the batter through a roti jala mould onto a hot pan.\nFold the pancakes into quarters.\nServe with chicken curry.", 60, 6, 'approved'],
            ['Cucur Udang Rangup', 'Snacks', 2, 'Crispy prawn fritters with bean sprouts, perfect for tea time.',
             "1 cup flour\n1/2 cup rice flour\n200 g small prawns\n1 cup bean sprouts\n1 stalk spring onion\nSalt and pepper\nOil for frying",
             "Mix the flours with water, salt and pepper into a thick batter.\nFold in the prawns, bean sprouts and spring onion.\nDrop spoonfuls into hot oil and fry until golden.\nDrain and serve with chilli sauce.", 30, 4, 'approved'],
            ['Mee Goreng Mamak', 'Main Dish', 0, 'Spicy and savoury fried yellow noodles with tofu and egg.',
             "400 g yellow noodles\n2 eggs\n2 pieces fried tofu\n3 tbsp chilli paste\n2 tbsp sweet soy sauce\nBean sprouts and choy sum\nShrimp or chicken (halal)",
             "Fry the chilli paste with garlic and onion until fragrant.\nAdd the protein and tofu, then the noodles.\nSeason with sweet soy sauce and toss well.\nPush the noodles aside, scramble the eggs, then mix everything.\nAdd the vegetables and serve hot.", 25, 2, 'approved'],
            ['Air Bandung Segar', 'Drinks', 1, 'Refreshing rose syrup milk drink for hot days.',
             "4 tbsp rose syrup\n2 cups cold milk\nIce cubes\n1 tbsp sweetened condensed milk",
             "Mix the rose syrup and condensed milk in a glass.\nPour in the cold milk and stir.\nAdd ice and serve.", 5, 2, 'approved'],
            ['Roti Canai Homemade', 'Breakfast', 2, 'Flaky, crispy flatbread you can make at home.',
             "3 cups flour\n1 egg\n1 cup water\n1/2 tsp salt\n2 tbsp ghee or margarine (halal)\nOil for resting",
             "Knead the dough with egg, water and salt until smooth.\nShape into balls and rest in oil for 2 hours.\nStretch each ball thin, fold and fry on a hot pan until golden.\nClap the roti to fluff it up and serve with dhal.", 150, 6, 'pending'],
            ['Karipap Kentang', 'Snacks', 0, 'Golden curry puffs filled with spiced potato.',
             "3 cups flour\n100 g butter (halal)\n3 potatoes, diced\n1 onion\n2 tbsp curry powder\nOil for frying",
             "Make the pastry dough and rest it for 30 minutes.\nCook the potatoes with onion and curry powder to make the filling.\nFill the rounds of dough and crimp the edges.\nFry until golden brown.", 90, 10, 'pending'],
        ];

        $created = [];
        foreach ($recipes as $r) {
            $created[] = Recipe::create([
                'user_id' => $members[$r[2]]->id,
                'category_id' => $cats[$r[1]]->id,
                'title' => $r[0],
                'description' => $r[3],
                'ingredients' => $r[4],
                'steps' => $r[5],
                'prep_time_minutes' => $r[6],
                'servings' => $r[7],
                'halal_declared' => true,
                'status' => $r[8],
            ]);
        }

        // ---------- reviews (members review recipes that are not their own) ----------
        $comments = [
            'Tasted just like my grandmother\'s. Highly recommended!',
            'Easy to follow and delicious.',
            'Great recipe, my family loved it.',
            'Turned out well, will make it again.',
            'Simple steps and the flavour is spot on.',
        ];

        $i = 0;
        foreach ($created as $recipe) {
            if ($recipe->status !== 'approved') {
                continue;
            }
            foreach ($members as $member) {
                if ($member->id === $recipe->user_id || ($i++ % 3 === 2)) {
                    continue;
                }
                Review::create([
                    'user_id' => $member->id,
                    'recipe_id' => $recipe->id,
                    'rating' => [5, 4, 5, 3, 4][$i % 5],
                    'comment' => $comments[$i % count($comments)],
                ]);
            }
        }

        // ---------- favourites ----------
        $members[0]->favouriteRecipes()->attach([$created[1]->id, $created[2]->id]);
        $members[1]->favouriteRecipes()->attach([$created[0]->id, $created[3]->id]);
        $members[2]->favouriteRecipes()->attach([$created[0]->id]);
    }
}
