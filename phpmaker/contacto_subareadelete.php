<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "contacto_subareainfo.php" ?>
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
$contacto_subarea_delete = new ccontacto_subarea_delete();
$Page =& $contacto_subarea_delete;

// Page init
$contacto_subarea_delete->Page_Init();

// Page main
$contacto_subarea_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var contacto_subarea_delete = new ew_Page("contacto_subarea_delete");

// page properties
contacto_subarea_delete.PageID = "delete"; // page ID
contacto_subarea_delete.FormID = "fcontacto_subareadelete"; // form ID
var EW_PAGE_ID = contacto_subarea_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
contacto_subarea_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
contacto_subarea_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
contacto_subarea_delete.ValidateRequired = false; // no JavaScript validation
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
if ($rs = $contacto_subarea_delete->LoadRecordset())
	$contacto_subarea_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($contacto_subarea_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$contacto_subarea_delete->Page_Terminate("contacto_subarealist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $contacto_subarea->TableCaption() ?><br><br>
<a href="<?php echo $contacto_subarea->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$contacto_subarea_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="contacto_subarea">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($contacto_subarea_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $contacto_subarea->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $contacto_subarea->csa_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $contacto_subarea->csa_car_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $contacto_subarea->csa_nom->FldCaption() ?></td>
		<td valign="top"><?php echo $contacto_subarea->csa_des->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$contacto_subarea_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$contacto_subarea_delete->lRecCnt++;

	// Set row properties
	$contacto_subarea->CssClass = "";
	$contacto_subarea->CssStyle = "";
	$contacto_subarea->RowAttrs = array();
	$contacto_subarea->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$contacto_subarea_delete->LoadRowValues($rs);

	// Render row
	$contacto_subarea_delete->RenderRow();
?>
	<tr<?php echo $contacto_subarea->RowAttributes() ?>>
		<td<?php echo $contacto_subarea->csa_cod->CellAttributes() ?>>
<div<?php echo $contacto_subarea->csa_cod->ViewAttributes() ?>><?php echo $contacto_subarea->csa_cod->ListViewValue() ?></div></td>
		<td<?php echo $contacto_subarea->csa_car_cod->CellAttributes() ?>>
<div<?php echo $contacto_subarea->csa_car_cod->ViewAttributes() ?>><?php echo $contacto_subarea->csa_car_cod->ListViewValue() ?></div></td>
		<td<?php echo $contacto_subarea->csa_nom->CellAttributes() ?>>
<div<?php echo $contacto_subarea->csa_nom->ViewAttributes() ?>><?php echo $contacto_subarea->csa_nom->ListViewValue() ?></div></td>
		<td<?php echo $contacto_subarea->csa_des->CellAttributes() ?>>
<div<?php echo $contacto_subarea->csa_des->ViewAttributes() ?>><?php echo $contacto_subarea->csa_des->ListViewValue() ?></div></td>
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
$contacto_subarea_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class ccontacto_subarea_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'contacto_subarea';

	// Page object name
	var $PageObjName = 'contacto_subarea_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $contacto_subarea;
		if ($contacto_subarea->UseTokenInUrl) $PageUrl .= "t=" . $contacto_subarea->TableVar . "&"; // Add page token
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
		global $objForm, $contacto_subarea;
		if ($contacto_subarea->UseTokenInUrl) {
			if ($objForm)
				return ($contacto_subarea->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($contacto_subarea->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccontacto_subarea_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (contacto_subarea)
		$GLOBALS["contacto_subarea"] = new ccontacto_subarea();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'contacto_subarea', TRUE);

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
		global $contacto_subarea;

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
		global $Language, $contacto_subarea;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["csa_cod"] <> "") {
			$contacto_subarea->csa_cod->setQueryStringValue($_GET["csa_cod"]);
			if (!is_numeric($contacto_subarea->csa_cod->QueryStringValue))
				$this->Page_Terminate("contacto_subarealist.php"); // Prevent SQL injection, exit
			$sKey .= $contacto_subarea->csa_cod->QueryStringValue;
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
			$this->Page_Terminate("contacto_subarealist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("contacto_subarealist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`csa_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in contacto_subarea class, contacto_subareainfo.php

		$contacto_subarea->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$contacto_subarea->CurrentAction = $_POST["a_delete"];
		} else {
			$contacto_subarea->CurrentAction = "I"; // Display record
		}
		switch ($contacto_subarea->CurrentAction) {
			case "D": // Delete
				$contacto_subarea->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($contacto_subarea->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $contacto_subarea;
		$DeleteRows = TRUE;
		$sWrkFilter = $contacto_subarea->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in contacto_subarea class, contacto_subareainfo.php

		$contacto_subarea->CurrentFilter = $sWrkFilter;
		$sSql = $contacto_subarea->SQL();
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
				$DeleteRows = $contacto_subarea->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['csa_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($contacto_subarea->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($contacto_subarea->CancelMessage <> "") {
				$this->setMessage($contacto_subarea->CancelMessage);
				$contacto_subarea->CancelMessage = "";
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
				$contacto_subarea->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $contacto_subarea;

		// Call Recordset Selecting event
		$contacto_subarea->Recordset_Selecting($contacto_subarea->CurrentFilter);

		// Load List page SQL
		$sSql = $contacto_subarea->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$contacto_subarea->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $contacto_subarea;
		$sFilter = $contacto_subarea->KeyFilter();

		// Call Row Selecting event
		$contacto_subarea->Row_Selecting($sFilter);

		// Load SQL based on filter
		$contacto_subarea->CurrentFilter = $sFilter;
		$sSql = $contacto_subarea->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$contacto_subarea->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $contacto_subarea;
		$contacto_subarea->csa_cod->setDbValue($rs->fields('csa_cod'));
		$contacto_subarea->csa_car_cod->setDbValue($rs->fields('csa_car_cod'));
		$contacto_subarea->csa_nom->setDbValue($rs->fields('csa_nom'));
		$contacto_subarea->csa_des->setDbValue($rs->fields('csa_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $contacto_subarea;

		// Initialize URLs
		// Call Row_Rendering event

		$contacto_subarea->Row_Rendering();

		// Common render codes for all row types
		// csa_cod

		$contacto_subarea->csa_cod->CellCssStyle = ""; $contacto_subarea->csa_cod->CellCssClass = "";
		$contacto_subarea->csa_cod->CellAttrs = array(); $contacto_subarea->csa_cod->ViewAttrs = array(); $contacto_subarea->csa_cod->EditAttrs = array();

		// csa_car_cod
		$contacto_subarea->csa_car_cod->CellCssStyle = ""; $contacto_subarea->csa_car_cod->CellCssClass = "";
		$contacto_subarea->csa_car_cod->CellAttrs = array(); $contacto_subarea->csa_car_cod->ViewAttrs = array(); $contacto_subarea->csa_car_cod->EditAttrs = array();

		// csa_nom
		$contacto_subarea->csa_nom->CellCssStyle = ""; $contacto_subarea->csa_nom->CellCssClass = "";
		$contacto_subarea->csa_nom->CellAttrs = array(); $contacto_subarea->csa_nom->ViewAttrs = array(); $contacto_subarea->csa_nom->EditAttrs = array();

		// csa_des
		$contacto_subarea->csa_des->CellCssStyle = ""; $contacto_subarea->csa_des->CellCssClass = "";
		$contacto_subarea->csa_des->CellAttrs = array(); $contacto_subarea->csa_des->ViewAttrs = array(); $contacto_subarea->csa_des->EditAttrs = array();
		if ($contacto_subarea->RowType == EW_ROWTYPE_VIEW) { // View row

			// csa_cod
			$contacto_subarea->csa_cod->ViewValue = $contacto_subarea->csa_cod->CurrentValue;
			$contacto_subarea->csa_cod->CssStyle = "";
			$contacto_subarea->csa_cod->CssClass = "";
			$contacto_subarea->csa_cod->ViewCustomAttributes = "";

			// csa_car_cod
			if (strval($contacto_subarea->csa_car_cod->CurrentValue) <> "") {
				$sFilterWrk = "`car_cod` = " . ew_AdjustSql($contacto_subarea->csa_car_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `car_nom` FROM `contacto_area`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$contacto_subarea->csa_car_cod->ViewValue = $rswrk->fields('car_nom');
					$rswrk->Close();
				} else {
					$contacto_subarea->csa_car_cod->ViewValue = $contacto_subarea->csa_car_cod->CurrentValue;
				}
			} else {
				$contacto_subarea->csa_car_cod->ViewValue = NULL;
			}
			$contacto_subarea->csa_car_cod->CssStyle = "";
			$contacto_subarea->csa_car_cod->CssClass = "";
			$contacto_subarea->csa_car_cod->ViewCustomAttributes = "";

			// csa_nom
			$contacto_subarea->csa_nom->ViewValue = $contacto_subarea->csa_nom->CurrentValue;
			$contacto_subarea->csa_nom->CssStyle = "";
			$contacto_subarea->csa_nom->CssClass = "";
			$contacto_subarea->csa_nom->ViewCustomAttributes = "";

			// csa_des
			$contacto_subarea->csa_des->ViewValue = $contacto_subarea->csa_des->CurrentValue;
			$contacto_subarea->csa_des->CssStyle = "";
			$contacto_subarea->csa_des->CssClass = "";
			$contacto_subarea->csa_des->ViewCustomAttributes = "";

			// csa_cod
			$contacto_subarea->csa_cod->HrefValue = "";
			$contacto_subarea->csa_cod->TooltipValue = "";

			// csa_car_cod
			$contacto_subarea->csa_car_cod->HrefValue = "";
			$contacto_subarea->csa_car_cod->TooltipValue = "";

			// csa_nom
			$contacto_subarea->csa_nom->HrefValue = "";
			$contacto_subarea->csa_nom->TooltipValue = "";

			// csa_des
			$contacto_subarea->csa_des->HrefValue = "";
			$contacto_subarea->csa_des->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($contacto_subarea->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$contacto_subarea->Row_Rendered();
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
