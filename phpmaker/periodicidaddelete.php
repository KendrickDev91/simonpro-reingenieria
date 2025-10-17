<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "periodicidadinfo.php" ?>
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
$periodicidad_delete = new cperiodicidad_delete();
$Page =& $periodicidad_delete;

// Page init
$periodicidad_delete->Page_Init();

// Page main
$periodicidad_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var periodicidad_delete = new ew_Page("periodicidad_delete");

// page properties
periodicidad_delete.PageID = "delete"; // page ID
periodicidad_delete.FormID = "fperiodicidaddelete"; // form ID
var EW_PAGE_ID = periodicidad_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
periodicidad_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
periodicidad_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
periodicidad_delete.ValidateRequired = false; // no JavaScript validation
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
if ($rs = $periodicidad_delete->LoadRecordset())
	$periodicidad_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($periodicidad_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$periodicidad_delete->Page_Terminate("periodicidadlist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $periodicidad->TableCaption() ?><br><br>
<a href="<?php echo $periodicidad->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$periodicidad_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="periodicidad">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($periodicidad_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $periodicidad->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $periodicidad->ipe_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $periodicidad->ipe_nom->FldCaption() ?></td>
		<td valign="top"><?php echo $periodicidad->ipe_dias->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$periodicidad_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$periodicidad_delete->lRecCnt++;

	// Set row properties
	$periodicidad->CssClass = "";
	$periodicidad->CssStyle = "";
	$periodicidad->RowAttrs = array();
	$periodicidad->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$periodicidad_delete->LoadRowValues($rs);

	// Render row
	$periodicidad_delete->RenderRow();
?>
	<tr<?php echo $periodicidad->RowAttributes() ?>>
		<td<?php echo $periodicidad->ipe_cod->CellAttributes() ?>>
<div<?php echo $periodicidad->ipe_cod->ViewAttributes() ?>><?php echo $periodicidad->ipe_cod->ListViewValue() ?></div></td>
		<td<?php echo $periodicidad->ipe_nom->CellAttributes() ?>>
<div<?php echo $periodicidad->ipe_nom->ViewAttributes() ?>><?php echo $periodicidad->ipe_nom->ListViewValue() ?></div></td>
		<td<?php echo $periodicidad->ipe_dias->CellAttributes() ?>>
<div<?php echo $periodicidad->ipe_dias->ViewAttributes() ?>><?php echo $periodicidad->ipe_dias->ListViewValue() ?></div></td>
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
$periodicidad_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class cperiodicidad_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'periodicidad';

	// Page object name
	var $PageObjName = 'periodicidad_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $periodicidad;
		if ($periodicidad->UseTokenInUrl) $PageUrl .= "t=" . $periodicidad->TableVar . "&"; // Add page token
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
		global $objForm, $periodicidad;
		if ($periodicidad->UseTokenInUrl) {
			if ($objForm)
				return ($periodicidad->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($periodicidad->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cperiodicidad_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (periodicidad)
		$GLOBALS["periodicidad"] = new cperiodicidad();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'periodicidad', TRUE);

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
		global $periodicidad;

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
		global $Language, $periodicidad;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["ipe_cod"] <> "") {
			$periodicidad->ipe_cod->setQueryStringValue($_GET["ipe_cod"]);
			if (!is_numeric($periodicidad->ipe_cod->QueryStringValue))
				$this->Page_Terminate("periodicidadlist.php"); // Prevent SQL injection, exit
			$sKey .= $periodicidad->ipe_cod->QueryStringValue;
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
			$this->Page_Terminate("periodicidadlist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("periodicidadlist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`ipe_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in periodicidad class, periodicidadinfo.php

		$periodicidad->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$periodicidad->CurrentAction = $_POST["a_delete"];
		} else {
			$periodicidad->CurrentAction = "I"; // Display record
		}
		switch ($periodicidad->CurrentAction) {
			case "D": // Delete
				$periodicidad->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($periodicidad->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $periodicidad;
		$DeleteRows = TRUE;
		$sWrkFilter = $periodicidad->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in periodicidad class, periodicidadinfo.php

		$periodicidad->CurrentFilter = $sWrkFilter;
		$sSql = $periodicidad->SQL();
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
				$DeleteRows = $periodicidad->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['ipe_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($periodicidad->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($periodicidad->CancelMessage <> "") {
				$this->setMessage($periodicidad->CancelMessage);
				$periodicidad->CancelMessage = "";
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
				$periodicidad->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $periodicidad;

		// Call Recordset Selecting event
		$periodicidad->Recordset_Selecting($periodicidad->CurrentFilter);

		// Load List page SQL
		$sSql = $periodicidad->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$periodicidad->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $periodicidad;
		$sFilter = $periodicidad->KeyFilter();

		// Call Row Selecting event
		$periodicidad->Row_Selecting($sFilter);

		// Load SQL based on filter
		$periodicidad->CurrentFilter = $sFilter;
		$sSql = $periodicidad->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$periodicidad->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $periodicidad;
		$periodicidad->ipe_cod->setDbValue($rs->fields('ipe_cod'));
		$periodicidad->ipe_nom->setDbValue($rs->fields('ipe_nom'));
		$periodicidad->ipe_dias->setDbValue($rs->fields('ipe_dias'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $periodicidad;

		// Initialize URLs
		// Call Row_Rendering event

		$periodicidad->Row_Rendering();

		// Common render codes for all row types
		// ipe_cod

		$periodicidad->ipe_cod->CellCssStyle = ""; $periodicidad->ipe_cod->CellCssClass = "";
		$periodicidad->ipe_cod->CellAttrs = array(); $periodicidad->ipe_cod->ViewAttrs = array(); $periodicidad->ipe_cod->EditAttrs = array();

		// ipe_nom
		$periodicidad->ipe_nom->CellCssStyle = ""; $periodicidad->ipe_nom->CellCssClass = "";
		$periodicidad->ipe_nom->CellAttrs = array(); $periodicidad->ipe_nom->ViewAttrs = array(); $periodicidad->ipe_nom->EditAttrs = array();

		// ipe_dias
		$periodicidad->ipe_dias->CellCssStyle = ""; $periodicidad->ipe_dias->CellCssClass = "";
		$periodicidad->ipe_dias->CellAttrs = array(); $periodicidad->ipe_dias->ViewAttrs = array(); $periodicidad->ipe_dias->EditAttrs = array();
		if ($periodicidad->RowType == EW_ROWTYPE_VIEW) { // View row

			// ipe_cod
			$periodicidad->ipe_cod->ViewValue = $periodicidad->ipe_cod->CurrentValue;
			$periodicidad->ipe_cod->CssStyle = "";
			$periodicidad->ipe_cod->CssClass = "";
			$periodicidad->ipe_cod->ViewCustomAttributes = "";

			// ipe_nom
			$periodicidad->ipe_nom->ViewValue = $periodicidad->ipe_nom->CurrentValue;
			$periodicidad->ipe_nom->CssStyle = "";
			$periodicidad->ipe_nom->CssClass = "";
			$periodicidad->ipe_nom->ViewCustomAttributes = "";

			// ipe_dias
			$periodicidad->ipe_dias->ViewValue = $periodicidad->ipe_dias->CurrentValue;
			$periodicidad->ipe_dias->ViewValue = ew_FormatNumber($periodicidad->ipe_dias->ViewValue, 0, -2, -2, -2);
			$periodicidad->ipe_dias->CssStyle = "";
			$periodicidad->ipe_dias->CssClass = "";
			$periodicidad->ipe_dias->ViewCustomAttributes = "";

			// ipe_cod
			$periodicidad->ipe_cod->HrefValue = "";
			$periodicidad->ipe_cod->TooltipValue = "";

			// ipe_nom
			$periodicidad->ipe_nom->HrefValue = "";
			$periodicidad->ipe_nom->TooltipValue = "";

			// ipe_dias
			$periodicidad->ipe_dias->HrefValue = "";
			$periodicidad->ipe_dias->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($periodicidad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$periodicidad->Row_Rendered();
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
