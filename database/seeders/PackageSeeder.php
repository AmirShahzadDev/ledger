<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;
use Stripe\Stripe;
use Stripe\Product;
use Stripe\Price;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $packages = [
            [
                'name' => 'Free Plan',
                'monthly_price' => 0.00,
                'annual_price' => null,
                'description' => 'A free package for our future clients to try our system out for 1 month',
                'storage' => 2,
                'unit' => 'GB',
                'total_storage' => 2048,
                'package_type' => 'trial', // Indicate this is a trial package
                'device_limit' => 1,
                'team_members' => 1,
                'features' => json_encode(['Progress Photos', 'Daily Reports', '1 Team Member']),
                'is_monthly' => true,
                'is_yearly' => false,
                'is_trial' => true, // Indicate this is a trial plan
            ],
            [
                'name' => 'Tier 1',
                'monthly_price' => 3.99,
                'annual_price' => 39.99,
                'description' => 'Starter package - 500 GB storage',
                'storage' => 500,
                'unit' => 'GB',
                'total_storage' => 512000,
                'package_type' => 'regular',
                'device_limit' => 3,
                'team_members' => 5,
                'features' => json_encode(['Progress Photos', 'Daily Reports', '5 Team Members', 'Unlimited Projects']),
                'is_monthly' => true,
                'is_yearly' => true,
                'is_trial' => false,
            ],
            [
                'name' => 'Tier 2',
                'monthly_price' => 7.99,
                'annual_price' => 85.99,
                'description' => 'Ideal for medium-sized firms. 1 TB storage',
                'storage' => 1,
                'unit' => 'TB',
                'total_storage' => 1048576,
                'package_type' => 'regular',
                'device_limit' => 3,
                'team_members' => null, // Unlimited
                'features' => json_encode(['Progress Photos', 'Daily Reports', 'Unlimited Team Members', 'Unlimited Projects']),
                'is_monthly' => true,
                'is_yearly' => true,
                'is_trial' => false,
            ],
        ];

        foreach ($packages as $pkg) {
            $existingPackage = Package::where('name', $pkg['name'])->first();
            if ($existingPackage) {
                $this->command->info("Package '{$pkg['name']}' already exists, skipping.");
                continue;
            }

            $productId = null;
            $monthlyPrice = null;
            $annualPrice = null;

            // Skip Stripe product creation for Free Plan (since it's free and trial-based)
            if ($pkg['name'] !== 'Free Plan') {
                $existingStripeProduct = null;
                try {
                    $products = Product::all(['limit' => 100]);
                    foreach ($products->data as $product) {
                        if ($product->name === $pkg['name']) {
                            $existingStripeProduct = $product;
                            break;
                        }
                    }
                } catch (\Exception $e) {
                    $this->command->error("Error checking for existing Stripe product: " . $e->getMessage());
                }

                if ($existingStripeProduct) {
                    $this->command->info("Stripe product '{$pkg['name']}' already exists, using existing ID: {$existingStripeProduct->id}");
                    $productId = $existingStripeProduct->id;
                } else {
                    try {
                        $product = Product::create([
                            'name' => $pkg['name'],
                            'description' => $pkg['description'],
                        ]);
                        $productId = $product->id;
                        $this->command->info("Created new Stripe product: {$pkg['name']} with ID: {$productId}");
                    } catch (\Exception $e) {
                        $this->command->error("Error creating Stripe product: " . $e->getMessage());
                        continue;
                    }
                }

                if ($existingStripeProduct) {
                    try {
                        $prices = Price::all([
                            'product' => $existingStripeProduct->id,
                            'limit' => 100,
                        ]);
                        foreach ($prices->data as $price) {
                            if (isset($price->recurring) && $price->recurring->interval === 'month') {
                                $monthlyPrice = $price;
                            }
                            if (isset($price->recurring) && $price->recurring->interval === 'year') {
                                $annualPrice = $price;
                            }
                        }
                    } catch (\Exception $e) {
                        $this->command->error("Error fetching prices: " . $e->getMessage());
                    }
                }

                if ($pkg['is_monthly'] && $pkg['monthly_price'] > 0 && !$monthlyPrice) {
                    try {
                        $monthlyPrice = Price::create([
                            'unit_amount' => $pkg['monthly_price'] * 100,
                            'currency' => 'usd',
                            'recurring' => ['interval' => 'month'],
                            'product' => $productId,
                        ]);
                        $this->command->info("Created monthly price for {$pkg['name']}");
                    } catch (\Exception $e) {
                        $this->command->error("Error creating monthly price: " . $e->getMessage());
                    }
                }

                if ($pkg['is_yearly'] && $pkg['annual_price'] > 0 && !$annualPrice) {
                    try {
                        $annualPrice = Price::create([
                            'unit_amount' => $pkg['annual_price'] * 100,
                            'currency' => 'usd',
                            'recurring' => ['interval' => 'year'],
                            'product' => $productId,
                        ]);
                        $this->command->info("Created annual price for {$pkg['name']}");
                    } catch (\Exception $e) {
                        $this->command->error("Error creating annual price: " . $e->getMessage());
                    }
                }
            }

            try {
                Package::create([
                    'name' => $pkg['name'],
                    'monthly_price' => $pkg['monthly_price'],
                    'annual_price' => $pkg['annual_price'],
                    'description' => $pkg['description'],
                    'status' => 'Active',
                    'storage' => $pkg['storage'],
                    'unit' => $pkg['unit'],
                    'total_storage' => $pkg['total_storage'],
                    'package_type' =>  $pkg['package_type'],
                    'device_limit' => $pkg['device_limit'],
                    'team_members' => $pkg['team_members'],
                    'features' => $pkg['features'],
                    'stripe_product_id' => $productId,
                    'stripe_monthly_price_id' => $monthlyPrice?->id,
                    'stripe_annual_price_id' => $annualPrice?->id,
                    'is_monthly' => $pkg['is_monthly'],
                    'is_yearly' => $pkg['is_yearly'],
                    'is_trial' => $pkg['is_trial'] ?? false, // New field to indicate trial plan
                ]);
                $this->command->info("Created database package entry for {$pkg['name']}");
            } catch (\Exception $e) {
                $this->command->error("Error creating database package: " . $e->getMessage());
            }
        }
    }
}