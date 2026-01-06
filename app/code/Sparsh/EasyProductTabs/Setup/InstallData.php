<?php
/**
 * Sparsh EasyProductTabs Module
 * php version 7.0.31
 *
 * @category Sparsh
 * @package  Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
namespace Sparsh\EasyProductTabs\Setup;

use Magento\Framework\Setup\InstallDataInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;

/**
 * Class InstallData
 *
 * @category Sparsh
 * @package  Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
class InstallData implements InstallDataInterface
{
    /**
     * @var \Sparsh\EasyProductTabs\Model\ProductTabs
     */
    protected $tabs;

    /**
     * InstallData constructor.
     * @param \Sparsh\EasyProductTabs\Model\ProductTabs $tabs
     */
    public function __construct(\Sparsh\EasyProductTabs\Model\ProductTabs $tabs)
    {
        $this->tabs = $tabs;
    }

    /**
     * @param ModuleDataSetupInterface $setup
     * @param ModuleContextInterface $context
     * @throws \Exception
     */
    public function install(ModuleDataSetupInterface $setup, ModuleContextInterface $context)
    {
        $data = [
            [
                'name' => 'product.info.description',
                'label' => '{{set_as_default}}',
                'store_id' => ['0'],
                'customer_group_id' => ['0', '1', '2', '3'],
                'type' => 'default',
                'sort_order' => '10',
                'content' => '{{set_as_default}}'
            ],
            [
                'name' => 'product.attributes',
                'label' => '{{set_as_default}}',
                'store_id' => ['0'],
                'customer_group_id' => ['0', '1', '2', '3'],
                'type' => 'default',
                'sort_order' => '20',
                'content' => '{{set_as_default}}'
            ],
            [
                'name' => 'reviews.tab',
                'label' => '{{set_as_default}}',
                'store_id' => ['0'],
                'customer_group_id' => ['0', '1', '2', '3'],
                'type' => 'default',
                'sort_order' => '30',
                'content' => '{{set_as_default}}'
            ],
            [
                'name' => 'recently.viewed.products',
                'label' => 'Recently Viewed Products',
                'store_id' => ['0'],
                'customer_group_id' => ['0', '1', '2'],
                'type' => 'custom',
                'is_active' => '0',
                'sort_order' => '40',
                'content' => '{{widget type="Magento\Catalog\Block\Widget\RecentlyViewed" uiComponent="widget_recently_viewed" page_size="5" show_attributes="name,image,price,learn_more" show_buttons="add_to_cart,add_to_compare,add_to_wishlist" template="product/widget/viewed/list.phtml"}}'
            ],
            [
                'name' => 'faq',
                'label' => 'FAQ',
                'store_id' => ['0'],
                'customer_group_id' => ['0', '1', '2', '3'],
                'type' => 'custom',
                'is_active' => '0',
                'sort_order' => '50',
                'content' => '<div class="accordion-container">
                                <h1 style ="color: blue;text-align:center;">FAQ - Frequently Asked Questions</h1>
                                <p>Welcome to Sparsh\'s FAQ! Here you\'ll find answers to our most asked questions. Still have something we should know? Send us an email, we\'re happy to help!</p>
                                <h2><strong>Q1:</strong> How can I change my shipping address?</h2>
                                <p><strong>A1:</strong> Consectetur morbi, suscipit donec semper vitae sed a class vivamus. Sodales montes porttitor adipiscing nisl sit dui sem fringilla elit. Sagittis lacinia montes nisl mollis lobortis cras nisi. Conubia montes odio taciti magnis morbi mauris lorem pulvinar mollis aliquam. Faucibus facilisi tempus tincidunt eu laoreet. Porta donec vitae suscipit habitasse fermentum vivamus!
<ul>
<li>Eget est ad potenti primis id rhoncus vestibulum vestibulum. Ante est vel mattis mattis. Vel eleifend auctor lorem, odio proin quisque potenti parturient euismod. Tristique massa quis morbi netus magna pretium laoreet. Inceptos eget massa ac lacinia vitae suspendisse orci nascetur vel torquent. Feugiat eleifend eget aenean facilisi sapien proin leo <em><span style="text-decoration: underline;"><strong>dictumst semper orci ipsum? Ultrices duis tellus consequat nostra.</strong></span></em></li>
</ul></p>
                                <h2><strong>Q2:</strong> How do I activate my account?</h2>
                                <p><strong>A2:</strong> The instructions to activate your account will be sent to your email once you have submitted the registration form. If you did not receive this email, your email service provider’s mailing software may be blocking it. You can try checking your junk / spam folder or contact us at magento@sparsh-technologies.com</p>
                                <h2><strong>Q3:</strong> How do I cancel my orders before I make a payment?</h2>
                                <p><strong>A3:</strong> After logging into your account, go to your Shopping Cart. Here, you will be able to make a payment or cancel your order. We will not give refunds if payment is verified.</p>
                                <h2><strong>Q4:</strong> How long will it take for my order to arrive after I make payment?</h2>
                                <p><strong>A4:</strong> Members who ship their orders within Inida should expect to receive their orders within 2 working days upon payment verification depending on the count of orders received.</p>
<p>If you experience delays in receiving your order, contact us immediately and we will help to confirm the status of your order.</p>
                                <h2><strong>Q5:</strong> What are the payment methods available?</h2>
                                <p><strong>A5:</strong> At the moment, we only accept Credit/Debit cards and Paypal payments.</p>
                                <h2><strong>Q6:</strong> How do I make payments using Paypal? How does it work?</h2>
                                <p><strong>A6:</strong> Paypal is the easiest way to make payments online. While checking out your order, you will be redirected to the Paypal website. Be sure to fill in correct details for fast &amp; hassle-free payment processing. After a successful Paypal payment, a payment advice will be automatically generated to Samplestore.com system for your order.</p>
<p>It\'s fast, easy &amp; secure.</p>
                                </div>'
            ]
        ];
        foreach ($data as $addData) {
            $this->tabs->loadPost($addData);
            $this->tabs->setData($addData)->save();
        }
    }
}
