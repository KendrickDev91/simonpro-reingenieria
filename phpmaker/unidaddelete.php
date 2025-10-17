<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "unidadinfo.php" ?>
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
$unidad_delete = new cunidad_delete();
$Page =& $unidad_delete;

// Page init
$unidad_delete->Page_Init();

// Page main
$unidad_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var unidad_delete = new ew_Page("unidad_delete");

// page properties
unidad_delete.PageID = "delete"; // page ID
unidad_delete.FormID = "funidaddelete"; // form ID
var EW_PAGE_ID = unidad_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
unidad_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
unidad_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
unidad_delete.ValidateRequired = false; // no JavaScript validation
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
if ($rs = $unidad_delete->LoadRecordset())
	$unidad_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($unidad_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$unidad_delete->Page_Terminate("unidadlist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $unidad->TableCaption() ?><br><br>
<a href="<?php echo $unidad->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$unidad_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="unidad">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($unidad_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $unidad->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $unidad->uni_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $unidad->uni_nom->FldCaption() ?></td>
		<td valign="top"><?php echo $unidad->uni_abr->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$unidad_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$unidad_delete->lRecCnt++;

	// Set row properties
	$unidad->CssClass = "";
	$unidad->CssStyle = "";
	$unidad->RowAttrs = array();
	$unidad->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$unidad_delete->LoadRowValues($rs);

	// Render row
	$unidad_delete->RenderRow();
?>
	<tr<?php echo $unidad->RowAttributes() ?>>
		<td<?php echo $unidad->uni_cod->CellAttributes() ?>>
<div<?php echo $unidad->uni_cod->ViewAttributes() ?>><?php echo $unidad->uni_cod->ListViewValue() ?></div></td>
		<td<?php echo $unidad->uni_nom->CellAttributes() ?>>
<div<?php echo $unidad->uni_nom->ViewAttributes() ?>><?php echo $unidad->uni_nom->ListViewValue() ?></div></td>
		<td<?php echo $unidad->uni_abr->CellAttributes() ?>>
<div<?php echo $unidad->uni_abr->ViewAttributes() ?>><?php echo $unidad->uni_abr->ListViewValue() ?></div></td>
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
$unidad_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class cunidad_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'unidad';

	// Page object name
	var $PageObjName = 'unidad_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $unidad;
		if ($unidad->UseTokenInUrl) $PageUrl .= "t=" . $unidad->TableVar . "&"; // Add page token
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
		global $objForm, $unidad;
		if ($unidad->UseTokenInUrl) {
			if ($objForm)
				return ($unidad->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($unidad->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cunidad_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (unidad)
		$GLOBALS["unidad"] = new cunidad();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'unidad', TRUE);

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
		global $unidad;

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
		global $Language, $unidad;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["uni_cod"] <> "") {
			$unidad->uni_cod->setQueryStringValue($_GET["uni_cod"]);
			if (!is_numeric($unidad->uni_cod->QueryStringValue))
				$this->Page_Terminate("unidadlist.php"); // Prevent SQL injection, exit
			$sKey .= $unidad->uni_cod->QueryStringValue;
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
			$this->Page_Terminate("unidadlist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("unidadlist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`uni_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in unidad class, unidadinfo.php

		$unidad->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$unidad->CurrentAction = $_POST["a_delete"];
		} else {
			$unidad->CurrentAction = "I"; // Display record
		}
		switch ($unidad->CurrentAction) {
			case "D": // Delete
				$unidad->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($unidad->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $unidad;
		$DeleteRows = TRUE;
		$sWrkFilter = $unidad->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in unidad class, unidadinfo.php

		$unidad->CurrentFilter = $sWrkFilter;
		$sSql = $unidad->SQL();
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
				$DeleteRows = $unidad->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['uni_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($unidad->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($unidad->CancelMessage <> "") {
				$this->setMessage($unidad->CancelMessage);
				$unidad->CancelMessage = "";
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
				$unidad->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $unidad;

		// Call Recordset Selecting event
		$unidad->Recordset_Selecting($unidad->CurrentFilter);

		// Load List page SQL
		$sSql = $unidad->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$unidad->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $unidad;
		$sFilter = $unidad->KeyFilter();

		// Call Row Selecting event
		$unidad->Row_Selecting($sFilter);

		// Load SQL based on filter
		$unidad->CurrentFilter = $sFilter;
		$sSql = $unidad->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$unidad->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $unidad;
		$unidad->uni_cod->setDbValue($rs->fields('uni_cod'));
		$unidad->uni_nom->setDbValue($rs->fields('uni_nom'));
		$unidad->uni_abr->setDbValue($rs->fields('uni_abr'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $unidad;

		// Initialize URLs
		// Call Row_Rendering event

		$unidad->Row_Rendering();

		// Common render codes for all row types
		// uni_cod

		$unidad->uni_cod->CellCssStyle = ""; $unidad->uni_cod->CellCssClass = "";
		$unidad->uni_cod->CellAttrs = array(); $unidad->uni_cod->ViewAttrs = array(); $unidad->uni_cod->EditAttrs = array();

		// uni_nom
		$unidad->uni_nom->CellCssStyle = ""; $unidad->uni_nom->CellCssClass = "";
		$unidad->uni_nom->CellAttrs = array(); $unidad->uni_nom->ViewAttrs = array(); $unidad->uni_nom->EditAttrs = array();

		// uni_abr
		$unidad->uni_abr->CellCssStyle = ""; $unidad->uni_abr->CellCssClass = "";
		$unidad->uni_abr->CellAttrs = array(); $unidad->uni_abr->ViewAttrs = array(); $unidad->uni_abr->EditAttrs = array();
		if ($unidad->RowType == EW_ROWTYPE_VIEW) { // View row

			// uni_cod
			$unidad->uni_cod->ViewValue = $unidad->uni_cod->CurrentValue;
			$unidad->uni_cod->CssStyle = "";
			$unidad->uni_cod->CssClass = "";
			$unidad->uni_cod->ViewCustomAttributes = "";

			// uni_nom
			$unidad->uni_nom->ViewValue = $unidad->uni_nom->CurrentValue;
			$unidad->uni_nom->CssStyle = "";
			$unidad->uni_nom->CssClass = "";
			$unidad->uni_nom->ViewCustomAttributes = "";

			// uni_abr
			$unidad->uni_abr->ViewValue = $unidad->uni_abr->CurrentValue;
			$unidad->uni_abr->CssStyle = "";
			$unidad->uni_abr->CssClass = "";
			$unidad->uni_abr->ViewCustomAttributes = "";

			// uni_cod
			$unidad->uni_cod->HrefValue = "";
			$unidad->uni_cod->TooltipValue = "";

			// uni_nom
			$unidad->uni_nom->HrefValue = "";
			$unidad->uni_nom->TooltipValue = "";

			// uni_abr
			$unidad->uni_abr->HrefValue = "";
			$unidad->uni_abr->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($unidad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$unidad->Row_Rendered();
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
