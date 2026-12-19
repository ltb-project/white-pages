CSV export
==========

The gallery feature list all photos with the user's names.

The gallery is displayed in menu. 

Activation
----------

Enable or disable this feature :

.. code-block:: php

    $use_csv = true;

File name
---------

Set the CSV file name :

.. code-block:: php

    $csv_filename = "white_pages_export_" . date("Y-m-d") . ".csv";

UTF-8 byte order mark
---------------------

To help Excel recognize UTF-8 when opening a CSV file directly, enable
the byte order mark (BOM). It is disabled by default because some CSV
readers treat it as part of the first column name.

.. code-block:: php

    $csv_utf8_bom = true;

Items
-----

List the items that will be put in CSV file :

.. code-block:: php

    $csv_items = array('firstname', 'lastname', 'mail','organization');

.. tip:: 

    To have same fields between Advanced search menu and CSV export :
    
    .. code-block:: php

        $csv_items = $search_result_items;
