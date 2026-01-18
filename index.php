<?php
//Creational Design Pattern
/**
 * [1] Singleton
 * [2] Factory 
 * [3] Abstract Factory 
 * [4] Builder 
 * [5] Prototype
 */
include_once "./DesignPattern/Singleton.php";
include_once "./DesignPattern/Factory.php";
include_once "./DesignPattern/AbstractFactory.php";
include_once "./DesignPattern/Builder.php";
include_once "./DesignPattern/Prototype.php";

// Singleton
function singleton() : void
{
    $instance1 = Singleton::getInstance();
    $instance2 = Singleton::getInstance();
    print_r($instance1 === $instance2);
}
//singleton();


//Factory
function factory() : void
{
    $car_factory = new CarFactory();
    $car1 = $car_factory->driveCar('honda');
    print_r($car1->driving());
}
//factory();

//AbstractFactory
function abstractFactory() : void
{
    $dark = new DarkUIFactory();
    $light = new LightUIFactory();
    renderUI($dark);
    renderUI($light);
}
function renderUI($factory) {
    $btn = $factory->renderButton();
    $cbx = $factory->renderCheckbox();
    print_r($btn->render());
    print_r($cbx->render());
}
//abstractFactory();

function builder() : void
{
    $user1 = new UserBuilder();
    $user1->setFirstname('Alexander Jerome')
          ->setLastname('Lobo')
          ->setAge(21)
          ->setEmail('alex@gmail.com')
          ->setJob('Student')
          ->build();
    print_r($user1);
}
//builder();

//Prototype
function prototype() : void
{
    $original = new Prototype('Aj','ajlobo@email.com');
    print_r($original);
    $copy = clone $original;
    print_r($copy);
}
//prototype();

// Structural
/**
 * [1] Adapter
 * [2] Bridge
 * [3] Composite
 * [4] Decorator
 * [5] Facade
 * [6] Flyweight
 * [7] Proxy
 */
include_once "./DesignPattern/Adapter.php";
include_once "./DesignPattern/Bridge.php";
include_once "./DesignPattern/Composite.php";
include_once "./DesignPattern/Decorator.php";
include_once "./DesignPattern/Facade.php";
include_once "./DesignPattern/Flyweight.php";
include_once "./DesignPattern/Proxy.php";

//Adapter
function adapter() : void 
{
    $gcash = new GcashAdapter();
    $maya = new MayaAdapter();
    $gcash->pay(100.24);
    $maya->pay(300.23);
}
//adapter();

//Bridge
function bridge() : void
{
    $tv = new TV();
    $remote = new Remote($tv);
    $remote->up();
    $remote->up();
    $remote->up();
    $remote->up();
    $tv->getVolume();
    $remote->down();
    $tv->getVolume();
}
//bridge();

//Composite
function composite() : void
{
    $file1 = new File(23);
    $file2 = new File(35);
    $folder1 = new Folder();
    $folder1->add($file1);
    $folder1->add($file2);
    print_r($folder1->getSize()); 
}
//composite();

//Decorator
function decorator() : void
{
    $basic_coffee = new BasicCoffee();
    $coffee_with_milk = new MilkDecorator($basic_coffee);
    $basic_coffee->make();
    $coffee_with_milk->make();
}
//decorator();

//Facade
function facade() : void
{
    $order = new Order();
    $order->makeOrder();
}
//facade();

//FlyWeight
function flyweight() : void
{
    $ch1 = CharactersFactory::get('A');
    $ch2 = CharactersFactory::get('A');
    var_dump($ch1 === $ch2);
}
//flyweight();

//Proxy
function proxy() : void 
{
    $proxy = new ProxyImage();
    $proxy->display(); //Load the image from RealImage
    $proxy->display(); //Load the image from Proxy
}
//proxy();

//Behavioral
/**
 * [1] Chain Of Responsibility
 * [2] Command
 * [3] Interpreter
 * [4] Iterator
 * [5] Memento
 * [6] Mediator
 * [7] Observer
 * [8] State
 * [9] Strategy
 * [10] Template Method
 * [11] Visitor
 */
include_once "./DesignPattern/ChainOfResponsibility.php";
include_once "./DesignPattern/Command.php";
include_once "./DesignPattern/Interpreter.php";
include_once "./DesignPattern/Iterator.php";
include_once "./DesignPattern/Mediator.php";
include_once "./DesignPattern/Memento.php";
include_once "./DesignPattern/Observer.php";
include_once "./DesignPattern/State.php";
include_once "./DesignPattern/Strategy.php";
include_once "./DesignPattern/TemplateMethod.php";
include_once "./DesignPattern/Visitor.php";
//Chain of Responsibility
function chain() : void
{
    $auth = new AuthMiddleware();
    $role = new RoleMiddleware();
    $dash = new DashBoard();
    $auth->setNext($role)->setNext($dash);

    $request = [
        'user'=>'ajlobo',
        'role' => 'admin'
    ];
    $auth->handle($request);
}
//chain();

//Command
function command() : void 
{
    $command = new SaveCommand();
    $button = new BTN($command);
    $button->clickSave();
}
//command();

//Interpret
function interpreter() : void
{
    $one = new NumberExpression(10);
    $two = new NumberExpression(23);
    $add = new AddExpression($one,$two);
    print_r($add->interpret());
}
//interpreter();

function iterator() : void
{
    $user_one = new UserCollection(['Aj','Lobo',21]);

    foreach($user_one as $user){
        echo $user . PHP_EOL;
    }
}
//iterator();

function mediator() : void
{
    $chatroom = new ChatRoom();
    $aj = new ChatUser('Aj',$chatroom);
    $dustin = new ChatUser('Dustin',$chatroom);
    $jc = new ChatUser('Jc',$chatroom);

    $chatroom->addUser($aj)
             ->addUser($dustin)
             ->addUser($jc);   

    $aj->send('Hi Everyone!');
    $jc->send('Hello Guys!');
    $dustin->send('Thank You');
}
//mediator();

function memento() : void
{
    $editor = new TextEditor();
    $history = new HistoryManager();

    $editor->write('Hi ');
    $history->save($editor->save());
    $editor->write('Alexander');
    $history->save($editor->save());
    $editor->delete(9);
    echo($editor->getContent(). "<br>");

    $editor->write('Jerome<br>');
    echo($editor->getContent());

    $memento = $history->undo();
    $editor->restore($memento);
    echo($editor->getContent());
}
//memento();

function observer() : void
{
    $product = new Product(100);
    $sms = new SMSNotification();
    $email = new EmailNotification();
    
    $product->attach($sms);
    $product->attach($email);
    
    $product->setNewPrice(80);
}
//observer();

function state() : void
{
    $traffic = new TrafficLight();

    $traffic->show();
    $traffic->next();

    $traffic->show();
    $traffic->next();

    $traffic->show();
    $traffic->next();

    $traffic->show();
}
//state();

function strategy() : void
{
    $checkout = new Checkout();

    $checkout->setPaymentStrategy(new CreditCard());
    $checkout->makePayment(400);

    $checkout->setPaymentStrategy(new EWallet());
    $checkout->makePayment(300);
}
//strategy();

function template() : void
{
    $pdf = new PDF();
    $pdf->process();
}
//template();

function visitor() : void
{
    $shapes = [new Circle(), new Square()];
    $calculator = new AreaCalculator();

    foreach($shapes as $shape){
        $shape->accept($calculator);
    }
}
visitor();