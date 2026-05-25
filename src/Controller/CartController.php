<?php
namespace App\Controller;
use App\Repository\ProductRepository;
use App\Service\Cart\CartHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
class CartController extends AbstractController
{
    public function __construct(private CartHandler $cartHandler) {}
    #[Route("/cart", name: "app_cart")]
    public function index(): Response
    {
        return $this->render("cart/index.html.twig", [
            "items" => $this->cartHandler->getCartItems(),
            "total" => $this->cartHandler->getTotal(),
        ]);
    }
    #[Route("/cart/add/{id}", name: "app_cart_add", methods: ["POST"])]
    public function add(int $id, Request $request, ProductRepository $productRepository): Response
    {
        $product = $productRepository->find($id);
        $data = $request->request->all();
        $quantity = 1;
        if (isset($data["add_to_cart"]["quantity"])) {
            $quantity = max(1, (int) $data["add_to_cart"]["quantity"]);
        } elseif (isset($data["quantity"])) {
            $quantity = max(1, (int) $data["quantity"]);
        }
        $this->cartHandler->addProduct($product, $quantity);
        return $this->redirectToRoute("app_cart");
    }
    #[Route("/cart/remove/{id}", name: "app_cart_remove")]
    public function remove(int $id): Response
    {
        $this->cartHandler->removeProduct($id);
        $this->addFlash("info", "Product removed from cart.");
        return $this->redirectToRoute("app_cart");
    }
    #[Route("/cart/clear", name: "app_cart_clear")]
    public function clear(): Response
    {
        $this->cartHandler->clearCart();
        return $this->redirectToRoute("app_cart");
    }
}