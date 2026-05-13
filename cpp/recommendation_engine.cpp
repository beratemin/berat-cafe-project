#include <iostream>
#include <map>
#include <string>
#include <vector>

struct Product {
    int id;
    std::string name;
    std::string category;
};

int main() {
    std::vector<Product> products = {
        {1, "Espresso", "coffee"},
        {2, "Cappuccino", "coffee"},
        {3, "Latte", "coffee"},
        {4, "Classic Burger", "fastfood"},
        {5, "Chicken Wrap", "fastfood"},
        {6, "Crispy Fries", "fastfood"},
    };

    std::map<std::string, std::string> pairings = {
        {"Espresso", "Crispy Fries"},
        {"Cappuccino", "Chicken Wrap"},
        {"Latte", "Classic Burger"},
    };

    std::cout << "Coffee & FastFood Pairing Suggestions\n";
    std::cout << "====================================\n";

    for (const auto& product : products) {
        if (product.category == "coffee" && pairings.find(product.name) != pairings.end()) {
            std::cout << product.name << " -> " << pairings[product.name] << '\n';
        }
    }

    std::cout << "\nTip: Integrate this output with your PHP API later.\n";
    return 0;
}
