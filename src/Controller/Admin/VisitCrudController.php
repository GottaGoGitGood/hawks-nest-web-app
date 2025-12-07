<?php

namespace App\Controller\Admin;

use App\Entity\Visit;
use App\Enum\VisitStatus;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class VisitCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Visit::class;
    }

    #[\Override]
    public function configureFields(string $pageName): iterable
    {
        return [
            AssociationField::new('user'),

            DateTimeField::new('date'),

            ChoiceField::new('visitStatus')
                ->setChoices(VisitStatus::cases())
                ->renderExpanded(false)
                ->setLabel('Status'),
        ];
    }
}
