<?php

namespace App\Controller\Admin;

use App\Entity\Visit;
use App\Enum\Reason;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_STUWRK')]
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
            DateTimeField::new('visitDate'),
            DateTimeField::new('creationDate'),
            ChoiceField::new('reason')
                ->setChoices(Reason::cases())
                ->renderExpanded(false)
                ->setLabel('Reason'),
            AssociationField::new('userOrder'),
            TextField::new('note'),
            BooleanField::new('open'),
        ];
    }
}
