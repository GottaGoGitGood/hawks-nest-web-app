<?php

namespace App\Controller\Admin;

use App\Entity\Inventory;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

#[IsGranted('ROLL_STUWRK')]
class InventoryCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Inventory::class;
    }

    #[\Override]
    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name'),
            TextField::new('brand'),
            ChoiceField::new('category')
            ->setChoices([
                'Beans' => 'beans',
                'Breakfast' => 'breakfast',
                'Canned Vegetables' => 'canned_vegetables',
                'Fruit' => 'fruit',
                'Meal Prep' => 'meal_prep',
                'Meat' => 'meat',
                'Miscellaneous' => 'miscellaneous',
                'Personal Care' => 'personal_care',
                'Ramen/Mac and Cheese' => 'ramen_mac_and_cheese',
                'Snack' => 'snack',
                'Soup/Canned' => 'soup_canned',
                'Starch and Sauce' => 'startch_and_sauce',
            ]),
            TextareaField::new('description')
                ->hideOnIndex(),
            TextareaField::new('allergens')
                ->hideOnIndex(),
            NumberField::new('onHand'),
            DateField::new('expirationDate'),
            ChoiceField::new('diet')
            ->setChoices([
                'Vegetarian' => 'vegetarian',
                'Vegan' => 'vegan',
                'Halal' => 'halal',
            ]),
            TextField::new('sku'),
        ];
    }
}
