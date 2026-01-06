#Sparsh Easy Product Tabs Module

This extension allows the admin to replace, re-order, customize, rename, and hide the default Magento tabs. It also allows us to create unlimited rule-based informative custom tabs, based on content from cms blocks or widgets or product attributes and attach them to specific products, store views, and customer groups.

##Support: 
version - 2.3.x

##How to install Extension

1. Download the archive file.
2. Unzip the file
3. Create a folder [Magento_Root]/app/code/Sparsh/EasyProductTabs
4. Drop/move the unzipped files

#Enable Extension:
- php bin/magento module:enable Sparsh_EasyProductTabs
- php bin/magento setup:upgrade
- php bin/magento cache:clean
- php bin/magento setup:static-content:deploy
- php bin/magento cache:flush

#Disable Extension:
- php bin/magento module:disable Sparsh_EasyProductTabs
- php bin/magento setup:upgrade
- php bin/magento cache:clean
- php bin/magento setup:static-content:deploy
- php bin/magento cache:flush
---
