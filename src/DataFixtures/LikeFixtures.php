<?php
namespace App\DataFixtures;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use App\Entity\User;
use App\Entity\Message;
use App\Entity\Like;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
class LikeFixtures extends Fixture implements DependentFixtureInterface
{
 private $faker;
 public function __construct(){
 $this->faker=Factory::create("fr_FR");

 }
 public function load(ObjectManager $manager): void
 {
 for($i=0;$i<10;$i++){
    $like = new Like();
    $like->setDate($this->faker->dateTimeThisYear());
    $like->setMessage($this->getReference('message'.mt_rand(0,9), Message::class));
    $like->setUser($this->getReference('user'.mt_rand(0,9), User::class));
    $this->addReference('like'.$i, $like);
    }
    $manager->flush();
    }
    public function getDependencies():array
    {
    return [
    UserFixtures::class,
    MessageFixtures::class,
    ];
    }
   }