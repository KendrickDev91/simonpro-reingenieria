<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "contacto_subcategoriainfo.php" ?>
<?php include "userfn7.php" ?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php

// Create page object
$contacto_subcategoria_delete = new ccontacto_subcategoria_delete();
$Page =& $contacto_subcategoria_delete;

// Page init
$contacto_subcategoria_delete->Page_Init();

// Page main
$contacto_subcategoria_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var contacto_subcategoria_delete = new ew_Page("contacto_subcategoria_delete");

// page properties
contacto_subcategoria_delete.PageID = "delete"; // page ID
contacto_subcategoria_delete.FormID = "fcontacto_subcategoriadelete"; // form ID
var EW_PAGE_ID = contacto_subcategoria_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
contacto_subcategoria_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
contacto_subcategoria_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
contacto_subcategoria_delete.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
// To include another .js script, use:
// ew_ClientScriptInclude("my_javascript.js"); 
//-->

</script>
<?php

// Load records for display
if ($rs = $contacto_subcategoria_delete->LoadRecordset())
	$contacto_subcategoria_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($contacto_subcategoria_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$contacto_subcategoria_delete->Page_Terminate("contacto_subcategorialist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $contacto_subcategoria->TableCaption() ?><br><br>
<a href="<?php echo $contacto_subcategoria->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$contacto_subcategoria_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="contacto_subcategoria">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($contacto_subcategoria_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $contacto_subcategoria->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $contacto_subcategoria->csc_cca_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $contacto_subcategoria->csc_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $contacto_subcategoria->csc_nom->FldCaption() ?></td>
		<td valign="top"><?php echo $contacto_subcategoria->csc_des->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$contacto_subcategoria_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$contacto_subcategoria_delete->lRecCnt++;

	// Set row properties
	$contacto_subcategoria->CssClass = "";
	$contacto_subcategoria->CssStyle = "";
	$contacto_subcategoria->RowAttrs = array();
	$contacto_subcategoria->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$contacto_subcategoria_delete->LoadRowValues($rs);

	// Render row
	$contacto_subcategoria_delete->RenderRow();
?>
	<tr<?php echo $contacto_subcategoria->RowAttributes() ?>>
		<td<?php echo $contacto_subcategoria->csc_cca_cod->CellAttributes() ?>>
<div<?php echo $contacto_subcategoria->csc_cca_cod->ViewAttributes() ?>><?php echo $contacto_subcategoria->csc_cca_cod->ListViewValue() ?></div></td>
		<td<?php echo $contacto_subcategoria->csc_cod->CellAttributes() ?>>
<div<?php echo $contacto_subcategoria->csc_cod->ViewAttributes() ?>><?php echo $contacto_subcategoria->csc_cod->ListViewValue() ?></div></td>
		<td<?php echo $contacto_subcategoria->csc_nom->CellAttributes() ?>>
<div<?php echo $contacto_subcategoria->csc_nom->ViewAttributes() ?>><?php echo $contacto_subcategoria->csc_nom->ListViewValue() ?></div></td>
		<td<?php echo $contacto_subcategoria->csc_des->CellAttributes() ?>>
<div<?php echo $contacto_subcategoria->csc_des->ViewAttributes() ?>><?php echo $contacto_subcategoria->csc_des->ListViewValue() ?></div></td>
	</tr>
<?php
	$rs->MoveNext();
}
$rs->Close();
?>
</tbody>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="Action" id="Action" value="<?php echo ew_BtnCaption($Language->Phrase("DeleteBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$contacto_subcategoria_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class ccontacto_subcategoria_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'contacto_subcategoria';

	// Page object name
	var $PageObjName = 'contacto_subcategoria_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $contacto_subcategoria;
		if ($contacto_subcategoria->UseTokenInUrl) $PageUrl .= "t=" . $contacto_subcategoria->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		if (@$_SESSION[EW_SESSION_MESSAGE] <> "") { // Append
			$_SESSION[EW_SESSION_MESSAGE] .= "<br>" . $v;
		} else {
			$_SESSION[EW_SESSION_MESSAGE] = $v;
		}
	}

	// Show message
	function ShowMessage() {
		$sMessage = $this->getMessage();
		$this->Message_Showing($sMessage);
		if ($sMessage <> "") { // Message in Session, display
			echo "<p><span class=\"ewMessage\">" . $sMessage . "</span></p>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm, $contacto_subcategoria;
		if ($contacto_subcategoria->UseTokenInUrl) {
			if ($objForm)
				return ($contacto_subcategoria->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($contacto_subcategoria->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccontacto_subcategoria_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (contacto_subcategoria)
		$GLOBALS["contacto_subcategoria"] = new ccontacto_subcategoria();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'contacto_subcategoria', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $contacto_subcategoria;

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $conn;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		 // Close connection
		$conn->Close();

		// Go to URL if specified
		$this->Page_Redirecting($url);
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}
	var $lTotalRecs = 0;
	var $lRecCnt;
	var $arRecKeys = array();

	//
	// Page main
	//
	function Page_Main() {
		global $Language, $contacto_subcategoria;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["csc_cod"] <> "") {
			$contacto_subcategoria->csc_cod->setQueryStringValue($_GET["csc_cod"]);
			if (!is_numeric($contacto_subcategoria->csc_cod->QueryStringValue))
				$this->Page_Terminate("contacto_subcategorialist.php"); // Prevent SQL injection, exit
			$sKey .= $contacto_subcategoria->csc_cod->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if ($bSingleDelete) {
			$nKeySelected = 1; // Set up key selected count
			$this->arRecKeys[0] = $sKey;
		} else {
			if (isset($_POST["key_m"])) { // Key in form
				$nKeySelected = count($_POST["key_m"]); // Set up key selected count
				$this->arRecKeys = ew_StripSlashes($_POST["key_m"]);
			}
		}
		if ($nKeySelected <= 0)
			$this->Page_Terminate("contacto_subcategorialist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("contacto_subcategorialist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`csc_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in contacto_subcategoria class, contacto_subcategoriainfo.php

		$contacto_subcategoria->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$contacto_subcategoria->CurrentAction = $_POST["a_delete"];
		} else {
			$contacto_subcategoria->CurrentAction = "I"; // Display record
		}
		switch ($contacto_subcategoria->CurrentAction) {
			case "D": // Delete
				$contacto_subcategoria->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($contacto_subcategoria->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $contacto_subcategoria;
		$DeleteRows = TRUE;
		$sWrkFilter = $contacto_subcategoria->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in contacto_subcategoria class, contacto_subcategoriainfo.php

		$contacto_subcategoria->CurrentFilter = $sWrkFilter;
		$sSql = $contacto_subcategoria->SQL();
		$conn->raiseErrorFn = 'ew_ErrorFn';
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE) {
			return FALSE;
		} elseif ($rs->EOF) {
			$this->setMessage($Language->Phrase("NoRecord")); // No record found
			$rs->Close();
			return FALSE;
		}
		$conn->BeginTrans();

		// Clone old rows
		$rsold = ($rs) ? $rs->GetRows() : array();
		if ($rs)
			$rs->Close();

		// Call row deleting event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$DeleteRows = $contacto_subcategoria->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['csc_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($contacto_subcategoria->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($contacto_subcategoria->CancelMessage <> "") {
				$this->setMessage($contacto_subcategoria->CancelMessage);
				$contacto_subcategoria->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("DeleteCancelled"));
			}
		}
		if ($DeleteRows) {
			$conn->CommitTrans(); // Commit the changes
		} else {
			$conn->RollbackTrans(); // Rollback changes
		}

		// Call Row Deleted event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$contacto_subcategoria->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $contacto_subcategoria;

		// Call Recordset Selecting event
		$contacto_subcategoria->Recordset_Selecting($contacto_subcategoria->CurrentFilter);

		// Load List page SQL
		$sSql = $contacto_subcategoria->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$contacto_subcategoria->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $contacto_subcategoria;
		$sFilter = $contacto_subcategoria->KeyFilter();

		// Call Row Selecting event
		$contacto_subcategoria->Row_Selecting($sFilter);

		// Load SQL based on filter
		$contacto_subcategoria->CurrentFilter = $sFilter;
		$sSql = $contacto_subcategoria->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$contacto_subcategoria->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $contacto_subcategoria;
		$contacto_subcategoria->csc_cca_cod->setDbValue($rs->fields('csc_cca_cod'));
		$contacto_subcategoria->csc_cod->setDbValue($rs->fields('csc_cod'));
		$contacto_subcategoria->csc_nom->setDbValue($rs->fields('csc_nom'));
		$contacto_subcategoria->csc_des->setDbValue($rs->fields('csc_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $contacto_subcategoria;

		// Initialize URLs
		// Call Row_Rendering event

		$contacto_subcategoria->Row_Rendering();

		// Common render codes for all row types
		// csc_cca_cod

		$contacto_subcategoria->csc_cca_cod->CellCssStyle = ""; $contacto_subcategoria->csc_cca_cod->CellCssClass = "";
		$contacto_subcategoria->csc_cca_cod->CellAttrs = array(); $contacto_subcategoria->csc_cca_cod->ViewAttrs = array(); $contacto_subcategoria->csc_cca_cod->EditAttrs = array();

		// csc_cod
		$contacto_subcategoria->csc_cod->CellCssStyle = ""; $contacto_subcategoria->csc_cod->CellCssClass = "";
		$contacto_subcategoria->csc_cod->CellAttrs = array(); $contacto_subcategoria->csc_cod->ViewAttrs = array(); $contacto_subcategoria->csc_cod->EditAttrs = array();

		// csc_nom
		$contacto_subcategoria->csc_nom->CellCssStyle = ""; $contacto_subcategoria->csc_nom->CellCssClass = "";
		$contacto_subcategoria->csc_nom->CellAttrs = array(); $contacto_subcategoria->csc_nom->ViewAttrs = array(); $contacto_subcategoria->csc_nom->EditAttrs = array();

		// csc_des
		$contacto_subcategoria->csc_des->CellCssStyle = ""; $contacto_subcategoria->csc_des->CellCssClass = "";
		$contacto_subcategoria->csc_des->CellAttrs = array(); $contacto_subcategoria->csc_des->ViewAttrs = array(); $contacto_subcategoria->csc_des->EditAttrs = array();
		if ($contacto_subcategoria->RowType == EW_ROWTYPE_VIEW) { // View row

			// csc_cca_cod
			if (strval($contacto_subcategoria->csc_cca_cod->CurrentValue) <> "") {
				$sFilterWrk = "`cca_cod` = " . ew_AdjustSql($contacto_subcategoria->csc_cca_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `cca_nom` FROM `contacto_categoria`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$contacto_subcategoria->csc_cca_cod->ViewValue = $rswrk->fields('cca_nom');
					$rswrk->Close();
				} else {
					$contacto_subcategoria->csc_cca_cod->ViewValue = $contacto_subcategoria->csc_cca_cod->CurrentValue;
				}
			} else {
				$contacto_subcategoria->csc_cca_cod->ViewValue = NULL;
			}
			$contacto_subcategoria->csc_cca_cod->CssStyle = "";
			$contacto_subcategoria->csc_cca_cod->CssClass = "";
			$contacto_subcategoria->csc_cca_cod->ViewCustomAttributes = "";

			// csc_cod
			$contacto_subcategoria->csc_cod->ViewValue = $contacto_subcategoria->csc_cod->CurrentValue;
			$contacto_subcategoria->csc_cod->CssStyle = "";
			$contacto_subcategoria->csc_cod->CssClass = "";
			$contacto_subcategoria->csc_cod->ViewCustomAttributes = "";

			// csc_nom
			$contacto_subcategoria->csc_nom->ViewValue = $contacto_subcategoria->csc_nom->CurrentValue;
			$contacto_subcategoria->csc_nom->CssStyle = "";
			$contacto_subcategoria->csc_nom->CssClass = "";
			$contacto_subcategoria->csc_nom->ViewCustomAttributes = "";

			// csc_des
			$contacto_subcategoria->csc_des->ViewValue = $contacto_subcategoria->csc_des->CurrentValue;
			$contacto_subcategoria->csc_des->CssStyle = "";
			$contacto_subcategoria->csc_des->CssClass = "";
			$contacto_subcategoria->csc_des->ViewCustomAttributes = "";

			// csc_cca_cod
			$contacto_subcategoria->csc_cca_cod->HrefValue = "";
			$contacto_subcategoria->csc_cca_cod->TooltipValue = "";

			// csc_cod
			$contacto_subcategoria->csc_cod->HrefValue = "";
			$contacto_subcategoria->csc_cod->TooltipValue = "";

			// csc_nom
			$contacto_subcategoria->csc_nom->HrefValue = "";
			$contacto_subcategoria->csc_nom->TooltipValue = "";

			// csc_des
			$contacto_subcategoria->csc_des->HrefValue = "";
			$contacto_subcategoria->csc_des->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($contacto_subcategoria->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$contacto_subcategoria->Row_Rendered();
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	function Message_Showing(&$msg) {

		// Example:
		//$msg = "your new message";

	}
}
?>
